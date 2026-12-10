import puppeteer from 'puppeteer';
import fs from 'fs';
import path from 'path';

const outDir = '/Volumes/Data/KARYA INOVASI/DOK AR&VR/SC AR&VR';
if (!fs.existsSync(outDir)) fs.mkdirSync(outDir, { recursive: true });

// Clean old/stale screenshots in target folder first
for (const f of fs.readdirSync(outDir)) {
  if (f.endsWith('.png')) {
    fs.unlinkSync(path.join(outDir, f));
  }
}

const CHROME = '/Users/estonia/.cache/puppeteer/chrome/mac_arm-127.0.6533.88/chrome-mac-arm64/Google Chrome for Testing.app/Contents/MacOS/Google Chrome for Testing';
const BASE = 'http://127.0.0.1:8002';
const delay = ms => new Promise(r => setTimeout(r, ms));

async function loginInContext(browser, email, password) {
  const context = await browser.createBrowserContext();
  const page = await context.newPage();
  await page.setViewport({ width: 1280, height: 900 });

  await page.goto(`${BASE}/login`, { waitUntil: 'domcontentloaded', timeout: 45000 });
  await page.waitForSelector('input[name="email"]', { timeout: 15000 });
  await page.type('input[name="email"]', email, { delay: 20 });
  await page.type('input[name="password"]', password, { delay: 20 });
  await Promise.all([
    page.waitForNavigation({ waitUntil: 'domcontentloaded', timeout: 45000 }),
    page.click('button[type="submit"]'),
  ]);
  await delay(1200);

  const currentUrl = page.url();
  if (currentUrl.includes('/login')) {
    throw new Error(`Login FAILED for ${email} (still at ${currentUrl})`);
  }
  console.log(`✅ Logged in as ${email} -> ${currentUrl}`);
  return { context, page };
}

async function capture(page, url, filename, opts = {}) {
  try {
    await page.goto(url, {
      waitUntil: opts.waitUntil || 'domcontentloaded',
      timeout: opts.timeout || 45000,
    });
    await delay(opts.delay || 2200);

    if (opts.afterLoad) {
      await opts.afterLoad(page);
      await delay(1000);
    }

    const finalUrl = page.url();
    if (opts.requireAuth && finalUrl.includes('/login')) {
      throw new Error(`Redirected to /login unexpectedly for ${url}`);
    }

    const dest = path.join(outDir, filename);
    await page.screenshot({ path: dest, fullPage: opts.fullPage !== false });
    const size = (fs.statSync(dest).size / 1024).toFixed(0);
    console.log(`  📸 ${filename} (${size} KB) [${finalUrl}]`);
  } catch (e) {
    console.error(`  ❌ Failed ${filename} [${url}]: ${e.message}`);
  }
}

(async () => {
  const browser = await puppeteer.launch({
    headless: true,
    executablePath: CHROME,
    args: ['--no-sandbox', '--disable-setuid-sandbox', '--enable-webgl', '--use-gl=angle', '--use-angle=swiftshader'],
  });

  try {
    // 1. GUEST / PUBLIC VISITOR
    console.log('\n=== 1. ROLE: GUEST / PENGUNJUNG ===');
    const guestCtx = await browser.createBrowserContext();
    const guestPage = await guestCtx.newPage();
    await guestPage.setViewport({ width: 1280, height: 900 });

    await capture(guestPage, `${BASE}/`, '01_guest_beranda.png');
    await capture(guestPage, `${BASE}/`, '02_guest_chatbot_terbuka.png', {
      fullPage: false,
      afterLoad: async (p) => {
        const btn = await p.$('#chatbot-toggle, [data-chatbot-toggle], button[aria-label*="Chat"], button:has-text("Chat")').catch(() => null);
        if (btn) await btn.click();
        else {
          await p.evaluate(() => {
            const toggle = document.querySelector('#chatbotToggle, #nxr-chat-toggle, .chatbot-toggle, button[onclick*="chat"]');
            if (toggle) toggle.click();
          });
        }
      },
    });
    await capture(guestPage, `${BASE}/destinasi/candi-borobudur`, '03_guest_detail_destinasi.png');
    await capture(guestPage, `${BASE}/vr/candi-borobudur`, '04_guest_vr_360.png', {
      waitUntil: 'domcontentloaded',
      timeout: 60000,
      delay: 4500,
      fullPage: false,
    });
    await capture(guestPage, `${BASE}/ar/candi-borobudur`, '05_guest_ar_3d_model.png', {
      waitUntil: 'domcontentloaded',
      timeout: 60000,
      delay: 4500,
      fullPage: false,
    });
    await capture(guestPage, `${BASE}/brosur/candi-borobudur`, '06_guest_brosur_ar.png');
    await capture(guestPage, `${BASE}/tiket/NXR-E8OBK6`, '07_guest_tiket_qr.png');
    await capture(guestPage, `${BASE}/login`, '08_guest_login.png');
    await capture(guestPage, `${BASE}/register`, '09_guest_register.png');
    await guestCtx.close();

    // 2. VISITOR (LOGGED IN: wisatawan@nusantaraxr.id)
    console.log('\n=== 2. ROLE: VISITOR (wisatawan@nusantaraxr.id) ===');
    const visitor = await loginInContext(browser, 'wisatawan@nusantaraxr.id', '1234567890');
    await capture(visitor.page, `${BASE}/tiket-saya`, '10_visitor_tiket_saya.png', { requireAuth: true });
    await capture(visitor.page, `${BASE}/destinasi/candi-borobudur`, '11_visitor_detail_destinasi_login.png', { requireAuth: true });
    await visitor.context.close();

    // 3. DESTINATION MANAGER (pengelola@nusantaraxr.id)
    console.log('\n=== 3. ROLE: DESTINATION MANAGER (pengelola@nusantaraxr.id) ===');
    const manager = await loginInContext(browser, 'pengelola@nusantaraxr.id', '1234567890');
    await capture(manager.page, `${BASE}/admin`, '12_pengelola_dashboard.png', { requireAuth: true });
    await capture(manager.page, `${BASE}/admin/destinasi/candi-borobudur/edit`, '13_pengelola_edit_destinasi_hotspot.png', { requireAuth: true });
    await capture(manager.page, `${BASE}/analitik`, '14_pengelola_analitik.png', { requireAuth: true });
    await manager.context.close();

    // 4. TICKET OFFICER (loket@nusantaraxr.id)
    console.log('\n=== 4. ROLE: TICKET OFFICER (loket@nusantaraxr.id) ===');
    const officer = await loginInContext(browser, 'loket@nusantaraxr.id', '1234567890');
    await capture(officer.page, `${BASE}/admin`, '15_loket_dashboard_verifikasi_qr.png', { requireAuth: true });
    await officer.context.close();

    // 5. SUPER ADMIN (admin@nusantaraxr.id)
    console.log('\n=== 5. ROLE: SUPER ADMIN (admin@nusantaraxr.id) ===');
    const admin = await loginInContext(browser, 'admin@nusantaraxr.id', '1234567890');
    await capture(admin.page, `${BASE}/admin`, '16_superadmin_dashboard.png', { requireAuth: true });
    await capture(admin.page, `${BASE}/admin/destinasi/candi-borobudur/edit`, '17_superadmin_edit_destinasi.png', { requireAuth: true });
    await capture(admin.page, `${BASE}/analitik`, '18_superadmin_analitik_chatbot.png', { requireAuth: true });
    await admin.context.close();

    console.log('\n🎉 Selesai! Semua screenshot tersimpan di:', outDir);
  } finally {
    await browser.close();
  }
})();
