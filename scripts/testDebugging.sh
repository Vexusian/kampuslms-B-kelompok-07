#!/usr/bin/env bash
# ==============================================================================
# KampusLMS — Skrip Pengujian Keamanan Otorisasi & Anti-IDOR (Server Produksi)
# Berdasarkan Dokumen: docs/keamanan.md & Tugas 4 / Kuis 12
# ==============================================================================

# Target URL Produksi (dapat di-override via argumen: ./test-auth.sh https://domain)
TARGET_URL="${1:-https://kampuslms-b-kelompok-07-production.up.railway.app}"
TARGET_URL="${TARGET_URL%/}" # Bersihkan trailing slash jika ada

# Akun Pengujian (Standar DatabaseSeeder)
ADMIN_EMAIL="${ADMIN_EMAIL:-admin@kampuslms.test}"
ADMIN_PASS="${ADMIN_PASS:-password}"

DOSEN_EMAIL="${DOSEN_EMAIL:-dosen@kampuslms.test}"
DOSEN_PASS="${DOSEN_PASS:-password}"

MHS_EMAIL="${MHS_EMAIL:-mahasiswa@kampuslms.test}"
MHS_PASS="${MHS_PASS:-password}"

# Warna Output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
BOLD='\033[1m'
NC='\033[0m' # No Color

TOTAL_TESTS=0
PASSED_TESTS=0
FAILED_TESTS=0

assert_status() {
    local test_name="$1"
    local expected_status="$2"
    local actual_status="$3"
    
    TOTAL_TESTS=$((TOTAL_TESTS + 1))
    
    # Menilai apakah status respon server termasuk penolakan akses yang sah
    if [[ "$actual_status" =~ ^($expected_status)$ ]]; then
        echo -e "  [${GREEN}PASSED${NC}] $test_name (HTTP $actual_status, Expected: $expected_status)"
        PASSED_TESTS=$((PASSED_TESTS + 1))
    else
        echo -e "  [${RED}FAILED${NC}] $test_name (HTTP $actual_status, Expected: $expected_status)"
        FAILED_TESTS=$((FAILED_TESTS + 1))
    fi
}

echo -e "${BOLD}====================================================================${NC}"
echo -e "${BOLD} Pengujian Keamanan Otorisasi & Titik Rawan IDOR KampusLMS${NC}"
echo -e " Target Server : ${BLUE}$TARGET_URL${NC}"
echo -e " Waktu Uji     : $(date '+%Y-%m-%d %H:%M:%S')"
echo -e "${BOLD}====================================================================${NC}\n"

# ------------------------------------------------------------------------------
# BAGIAN 0: UJI KEAMANAN DASAR SERVER PRODUKSI (.env & Document Root)
# ------------------------------------------------------------------------------
echo -e "${YELLOW}${BOLD}[0] Uji Kebocoran File Sensitif & Keamanan Server (.env)${NC}"

# Cek kebocoran file .env (Wajib 404 Not Found atau 403 Forbidden, TIDAK BOLEH 200)
STATUS_ENV=$(curl -s -o /dev/null -w "%{http_code}" -k "$TARGET_URL/.env")
assert_status "Pencegahan Kebocoran .env (curl -I $TARGET_URL/.env)" "403|404" "$STATUS_ENV"

# Cek apakah Document Root bocor ke direktori internal storage (tambahkan flag -L)
STATUS_STORAGE=$(curl -s -L -o /dev/null -w "%{http_code}" -k "$TARGET_URL/storage/app/private/")
assert_status "Pencegahan Akses Folder Privat (Storage Private)" "301|403|404" "$STATUS_STORAGE"


# ------------------------------------------------------------------------------
# BAGIAN 1: AUTENTIKASI DAN PEROLEHAN TOKEN PENGUJIAN
# ------------------------------------------------------------------------------
echo -e "\n${YELLOW}${BOLD}[1] Memperoleh Kredensial & Token Sanctum (API Authentication)${NC}"

login_user() {
    local email="$1"
    local pass="$2"
    local response
    response=$(curl -s -k -X POST "$TARGET_URL/api/v1/auth/login" \
        -H "Accept: application/json" \
        -H "Content-Type: application/json" \
        -d "{\"email\":\"$email\",\"password\":\"$pass\"}")
    
    echo "$response" | grep -o '"token":"[^"]*' | cut -d'"' -f4
}

TOKEN_DOSEN=$(login_user "$DOSEN_EMAIL" "$DOSEN_PASS")
TOKEN_MHS=$(login_user "$MHS_EMAIL" "$MHS_PASS")

if [ -n "$TOKEN_DOSEN" ]; then
    echo -e "  [${GREEN}OK${NC}] Login Dosen Berhasil ($DOSEN_EMAIL)"
else
    echo -e "  [${YELLOW}WARN${NC}] Login Dosen via API tidak mendapat token (Mungkin akun seeder berbeda)"
fi

if [ -n "$TOKEN_MHS" ]; then
    echo -e "  [${GREEN}OK${NC}] Login Mahasiswa Berhasil ($MHS_EMAIL)"
else
    echo -e "  [${YELLOW}WARN${NC}] Login Mahasiswa via API tidak mendapat token"
fi



# ------------------------------------------------------------------------------
# BAGIAN 5: TITIK RAWAN IDOR SUBMISSION (Tabel Keamanan No. 10 & No. 11)
# Mahasiswa dilarang melihat berkas tugas mahasiswa lain & rekap tugas kelas
# ------------------------------------------------------------------------------
echo -e "\n${YELLOW}${BOLD}[5] Menguji Titik Rawan IDOR Pengumpulan Tugas (Submissions)${NC}"

STATUS_MHS_VIEW_SUBMISSION=$(curl -s -o /dev/null -w "%{http_code}" -k "$TARGET_URL/submissions/1" \
    -H "Accept: application/json" \
    -H "Authorization: Bearer $TOKEN_MHS")
assert_status "Mahasiswa GET /submissions/{id_orang_lain} (Intip Tugas Mahasiswa Lain)" "401|403|404" "$STATUS_MHS_VIEW_SUBMISSION"

STATUS_MHS_DOWNLOAD_SUBMISSION=$(curl -s -o /dev/null -w "%{http_code}" -k "$TARGET_URL/submissions/1/download" \
    -H "Accept: application/json" \
    -H "Authorization: Bearer $TOKEN_MHS")
assert_status "Mahasiswa GET /submissions/{id_orang_lain}/download (Unduh File Siswa Lain)" "401|403|404" "$STATUS_MHS_DOWNLOAD_SUBMISSION"

STATUS_MHS_LIST_SUBMISSIONS=$(curl -s -o /dev/null -w "%{http_code}" -k "$TARGET_URL/dosen/assignments/1/submissions" \
    -H "Accept: application/json" \
    -H "Authorization: Bearer $TOKEN_MHS")
assert_status "Mahasiswa GET /dosen/assignments/1/submissions (Intip Seluruh Submissions)" "401|403|404" "$STATUS_MHS_LIST_SUBMISSIONS"

