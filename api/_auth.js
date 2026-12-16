const crypto = require('crypto');

/**
 * Constant-time check of server-configured NEPTUNE_ADMIN_TOKEN.
 * Rejects with 503 if unconfigured, 401 if missing/invalid.
 */
function requireAdminAuth(req, res) {
  const expected = (process.env.NEPTUNE_ADMIN_TOKEN || '').trim();
  if (!expected) {
    res.status(503).json({
      success: false,
      message: 'توکن مدیریت سرور (NEPTUNE_ADMIN_TOKEN) پیکربندی نشده است.'
    });
    return false;
  }

  const authHeader = (req.headers['authorization'] || '').toString();
  const bearerToken = authHeader.toLowerCase().startsWith('bearer ')
    ? authHeader.slice(7).trim()
    : '';
  const headerToken = (req.headers['x-admin-token'] || '').toString().trim();
  const provided = bearerToken || headerToken;

  if (!provided) {
    res.status(401).json({
      success: false,
      message: 'احراز هویت مدیریت الزامی است.'
    });
    return false;
  }

  const expectedBuf = Buffer.from(expected, 'utf8');
  const providedBuf = Buffer.from(provided, 'utf8');
  if (expectedBuf.length !== providedBuf.length || !crypto.timingSafeEqual(expectedBuf, providedBuf)) {
    res.status(401).json({
      success: false,
      message: 'توکن مدیریت نامعتبر است.'
    });
    return false;
  }

  return true;
}

/**
 * Load Ed25519 private signing key strictly from server environment variables.
 */
function getSigningKey() {
  const rawHex = (process.env.NEPTUNE_LICENSE_PRIVKEY || process.env.DAKHL_LICENSE_PRIVKEY || '').trim();
  if (!rawHex || rawHex.length < 64) {
    return null;
  }
  const seedHex = rawHex.slice(0, 64);
  if (!/^[0-9a-f]{64}$/i.test(seedHex)) {
    return null;
  }
  try {
    const pkcs8Der = Buffer.concat([
      Buffer.from('302e020100300506032b657004220420', 'hex'),
      Buffer.from(seedHex, 'hex')
    ]);
    return crypto.createPrivateKey({ key: pkcs8Der, format: 'der', type: 'pkcs8' });
  } catch (e) {
    return null;
  }
}

module.exports = {
  requireAdminAuth,
  getSigningKey
};
