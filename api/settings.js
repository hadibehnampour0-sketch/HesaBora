const { getLiveConfig, saveLiveConfig } = require('./_config');
const { requireAdminAuth } = require('./_auth');

module.exports = async (req, res) => {
  res.setHeader('Access-Control-Allow-Origin', '*');
  res.setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS');
  res.setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Admin-Token');
  res.setHeader('Cache-Control', 'no-cache, no-store, must-revalidate');

  if (req.method === 'OPTIONS') {
    return res.status(200).end();
  }

  if (req.method === 'POST') {
    if (!requireAdminAuth(req, res)) {
      return;
    }

    try {
      const currentConfig = await getLiveConfig();
      const body = req.body || {};
      const updated = JSON.parse(JSON.stringify(currentConfig));

      if (body.site && typeof body.site === 'object') {
        updated.site = Object.assign(updated.site || {}, body.site);
      }
      if (body.plans && typeof body.plans === 'object') {
        updated.plans = Object.assign(updated.plans || {}, body.plans);
      }
      if (body.addons && typeof body.addons === 'object') {
        updated.addons = Object.assign(updated.addons || {}, body.addons);
      }
      if (Array.isArray(body.coupons)) {
        updated.coupons = body.coupons;
      }

      const saveResult = await saveLiveConfig(updated);

      return res.status(200).json({
        success: true,
        message: 'تنظیمات وب‌سایت با موفقیت در فضای ابری نپتون ذخیره و در سراسر سایت اعمال شد.',
        config: updated,
        cloudSync: saveResult
      });
    } catch (e) {
      return res.status(500).json({
        success: false,
        message: 'خطا در ذخیره‌سازی تنظیمات روی سرور.'
      });
    }
  }

  const currentConfig = await getLiveConfig();
  return res.status(200).json({
    success: true,
    config: currentConfig
  });
};
