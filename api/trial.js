const crypto = require('crypto');
const { getSigningKey } = require('./_auth');

function ksortRecursive(obj) {
  if (Array.isArray(obj)) {
    return obj.map(ksortRecursive);
  }
  if (obj !== null && typeof obj === 'object') {
    return Object.keys(obj)
      .sort()
      .reduce((acc, key) => {
        acc[key] = ksortRecursive(obj[key]);
        return acc;
      }, {});
  }
  return obj;
}

module.exports = async (req, res) => {
  // Allow CORS
  res.setHeader('Access-Control-Allow-Origin', '*');
  res.setHeader('Access-Control-Allow-Methods', 'POST, OPTIONS');
  res.setHeader('Access-Control-Allow-Headers', 'Content-Type, X-CSRF-TOKEN');

  if (req.method === 'OPTIONS') {
    return res.status(200).end();
  }

  if (req.method !== 'POST') {
    return res.status(405).json({ success: false, message: 'Method Not Allowed' });
  }

  const signingKey = getSigningKey();
  if (!signingKey) {
    return res.status(503).json({
      success: false,
      message: 'سرویس صدور خودکار لایسنس آزمایشی در حال حاضر پیکربندی نشده است.'
    });
  }

  const body = req.body || {};
  const customerName = body.customer_name || 'کاربر آزمایشی نپتون';
  const phone = body.phone || '۰۹۱۲۰۰۰۰۰۰۰';
  const businessType = body.business_type || 'فروشگاهی';

  const now = Math.floor(Date.now() / 1000);
  const expiresAt = now + (14 * 86400);

  const payload = {
    v: 2,
    kid: process.env.NEPTUNE_LICENSE_KID || 'neptune-prod-2026',
    lic_id: crypto.randomUUID(),
    org: `${customerName} (${phone}) - ${businessType}`,
    tier: 'trial',
    modules: ['*'],
    limits: {
      companies: 2,
      users: 5,
      devices: 2
    },
    issued_at: now,
    not_before: now,
    expires_at: expiresAt,
    grace_days: 14,
    fingerprint: '*',
    issuer: 'Neptune Licensing Authority (Cloud Trial Gateway)',
    nonce: crypto.randomBytes(8).toString('hex')
  };

  const sortedPayload = ksortRecursive(payload);
  const canonicalJson = JSON.stringify(sortedPayload);
  const payloadBase64 = Buffer.from(canonicalJson, 'utf8').toString('base64url');

  // Sign using server-configured Ed25519 key
  const signature = crypto.sign(null, Buffer.from(canonicalJson, 'utf8'), signingKey);
  const sigBase64 = signature.toString('base64url');

  const licenseKey = `NEPTUNE-LIC-v2.${payloadBase64}.${sigBase64}`;

  return res.status(200).json({
    success: true,
    message: 'لایسنس آزمایشی ۱۴ روزه نرم‌افزار نپتون با دسترسی کامل به تمام ماژول‌ها برای شما صادر شد.',
    license_key: licenseKey,
    edition: 'نسخه آزمایشی نامحدود نپتون (Trial)',
    days: 14,
    expires_at: new Date(expiresAt * 1000).toISOString().split('T')[0]
  });
};
