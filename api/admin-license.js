const crypto = require('crypto');
const { requireAdminAuth, getSigningKey } = require('./_auth');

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
  res.setHeader('Access-Control-Allow-Origin', '*');
  res.setHeader('Access-Control-Allow-Methods', 'POST, OPTIONS');
  res.setHeader('Access-Control-Allow-Headers', 'Content-Type, X-CSRF-TOKEN, Authorization, X-Admin-Token');

  if (req.method === 'OPTIONS') {
    return res.status(200).end();
  }

  if (req.method !== 'POST') {
    return res.status(405).json({ success: false, message: 'Method Not Allowed' });
  }

  if (!requireAdminAuth(req, res)) {
    return;
  }

  const signingKey = getSigningKey();
  if (!signingKey) {
    return res.status(503).json({
      success: false,
      message: 'کلید امضای لایسنس روی سرور پیکربندی نشده است.'
    });
  }

  const body = req.body || {};
  const customerName = body.customer_name || 'مشتری تجاری نپتون';
  const tier = body.plan || 'commercial';
  const fingerprint = body.fingerprint || '*';
  const companies = parseInt(body.companies, 10) || 1;
  const users = parseInt(body.users, 10) || 3;
  const duration = body.duration || 'lifetime';

  const now = Math.floor(Date.now() / 1000);
  let expiresAt = null;
  if (duration !== 'lifetime') {
    const days = parseInt(duration, 10) || 365;
    expiresAt = now + (days * 86400);
  }

  const planModules = {
    shop: ['accounting', 'invoicing', 'inventory', 'banking', 'pos', 'tax_moadian'],
    basic: ['accounting', 'invoicing', 'inventory', 'banking', 'pos', 'tax_moadian'],
    commercial: ['accounting', 'invoicing', 'inventory', 'banking', 'pos', 'tax_moadian', 'multi_warehouse', 'cheque_mgmt', 'sms_automation'],
    professional: ['accounting', 'invoicing', 'inventory', 'banking', 'pos', 'tax_moadian', 'multi_warehouse', 'cheque_mgmt', 'sms_automation'],
    distribution: ['accounting', 'invoicing', 'inventory', 'banking', 'pos', 'tax_moadian', 'multi_warehouse', 'cheque_mgmt', 'distribution_visitor', 'fleet_tracking', 'sms_automation'],
    manufacturing: ['accounting', 'invoicing', 'inventory', 'banking', 'pos', 'tax_moadian', 'multi_warehouse', 'cheque_mgmt', 'production_bom', 'cost_accounting', 'sms_automation'],
    enterprise: ['*'],
    trial: ['*']
  };

  if (!Object.prototype.hasOwnProperty.call(planModules, tier)) {
    return res.status(400).json({
      success: false,
      message: 'نگارش یا پلن انتخاب‌شده نامعتبر است.'
    });
  }

  const payload = {
    v: 2,
    kid: process.env.NEPTUNE_LICENSE_KID || 'neptune-prod-2026',
    lic_id: crypto.randomUUID(),
    org: customerName,
    tier: tier,
    modules: planModules[tier],
    limits: {
      companies: companies,
      users: users,
      devices: users
    },
    issued_at: now,
    not_before: now,
    expires_at: expiresAt,
    grace_days: 14,
    fingerprint: fingerprint,
    issuer: 'Neptune Web Portal (Cloud Authority)',
    nonce: crypto.randomBytes(8).toString('hex')
  };

  const sortedPayload = ksortRecursive(payload);
  const canonicalJson = JSON.stringify(sortedPayload);
  const payloadBase64 = Buffer.from(canonicalJson, 'utf8').toString('base64url');

  try {
    const signature = crypto.sign(null, Buffer.from(canonicalJson, 'utf8'), signingKey);
    const sigBase64 = signature.toString('base64url');
    const licenseKey = `NEPTUNE-LIC-v2.${payloadBase64}.${sigBase64}`;

    return res.status(200).json({
      success: true,
      license_key: licenseKey,
      payload: sortedPayload,
      message: 'کلید لایسنس رسمی نپتون با امضای دیجیتال معتبر صادر گردید.'
    });
  } catch (e) {
    return res.status(500).json({
      success: false,
      message: 'خطا در امضای دیجیتال لایسنس.'
    });
  }
};
