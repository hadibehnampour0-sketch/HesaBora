#!/usr/bin/env bash
# Encrypted MariaDB Backup to S3-Compatible Object Storage (e.g., ArvanCloud / ParsPack)
set -euo pipefail

TIMESTAMP=$(date +"%Y-%m-%d_%H-%M-%S")
BACKUP_DIR="${BACKUP_DIR:-/tmp/neptune-backups}"
CONTAINER_NAME="${MARIADB_CONTAINER:-mariadb}"
DB_NAME="${DB_DATABASE:-freeamir}"
DB_USER="${DB_USERNAME:-freeamir}"
DB_PASS="${DB_PASSWORD:?DB_PASSWORD must be set}"
BACKUP_PASSPHRASE="${BACKUP_PASSPHRASE:?BACKUP_PASSPHRASE must be set}"
S3_BUCKET="${S3_BUCKET:?S3_BUCKET must be set}"
S3_ENDPOINT="${S3_ENDPOINT:-https://s3.ir-thr-at1.arvanstorage.ir}"

mkdir -p "${BACKUP_DIR}"
RAW_SQL="${BACKUP_DIR}/${DB_NAME}_${TIMESTAMP}.sql.gz"
ENC_FILE="${RAW_SQL}.enc"

echo "[1/3] Dumping MariaDB database ${DB_NAME}..."
docker exec "${CONTAINER_NAME}" mariadb-dump -u"${DB_USER}" -p"${DB_PASS}" --single-transaction --routines --triggers "${DB_NAME}" | gzip -9 > "${RAW_SQL}"

echo "[2/3] Encrypting backup with AES-256-CBC..."
openssl enc -aes-256-cbc -salt -pbkdf2 -in "${RAW_SQL}" -out "${ENC_FILE}" -pass env:BACKUP_PASSPHRASE
rm -f "${RAW_SQL}"

echo "[3/3] Uploading ${ENC_FILE} to ${S3_BUCKET}..."
aws --endpoint-url "${S3_ENDPOINT}" s3 cp "${ENC_FILE}" "s3://${S3_BUCKET}/db/${DB_NAME}_${TIMESTAMP}.sql.gz.enc"
rm -f "${ENC_FILE}"

echo "Backup complete: s3://${S3_BUCKET}/db/${DB_NAME}_${TIMESTAMP}.sql.gz.enc"
