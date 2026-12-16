const { requireAdminAuth } = require('./_auth');

module.exports = async (req, res) => {
  res.setHeader('Access-Control-Allow-Origin', '*');
  res.setHeader('Access-Control-Allow-Methods', 'POST, OPTIONS');
  res.setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Admin-Token');
  res.setHeader('Cache-Control', 'no-cache, no-store, must-revalidate');

  if (req.method === 'OPTIONS') {
    return res.status(200).end();
  }

  if (req.method !== 'POST') {
    return res.status(405).json({ success: false, message: 'Method Not Allowed' });
  }

  if (!req.headers['authorization'] && req.body && req.body.token) {
    req.headers['authorization'] = `Bearer ${String(req.body.token).trim()}`;
  }

  if (!requireAdminAuth(req, res)) {
    return;
  }

  return res.status(200).json({
    success: true,
    message: 'احراز هویت مدیریت با موفقیت تایید شد.'
  });
};
