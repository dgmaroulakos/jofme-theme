/** node .tests/checkout-ux.cjs */
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const root = path.resolve(__dirname, '..');

const boot = fs.readFileSync(path.join(root, 'functions.php'), 'utf8');
const php = fs.readFileSync(path.join(root, 'inc/checkout.php'), 'utf8');
const css = fs.readFileSync(path.join(root, 'assets/css/checkout.css'), 'utf8');
const js = fs.readFileSync(path.join(root, 'assets/js/checkout.js'), 'utf8');
const form = fs.readFileSync(path.join(root, 'woocommerce/checkout/form-checkout.php'), 'utf8');
const workflow = fs.readFileSync(path.join(root, '.github/workflows/release.yml'), 'utf8');

assert.match(boot, /\/inc\/checkout\.php/);
assert.match(php, /function jofme_checkout_progress/);
assert.match(php, /Καλάθι/);
assert.match(php, /Ολοκλήρωση αγοράς/);
assert.match(php, /woocommerce_checkout_order_review[\s\S]*woocommerce_checkout_payment/);
assert.match(php, /woocommerce_cross_sell_display/);
assert.match(php, /jofme-checkout/);
assert.match(form, /jofme-checkout-grid/);
assert.match(form, /jofme-checkout-grid__sidebar/);
assert.match(form, /woocommerce_checkout_after_customer_details/);
assert.match(css, /\.jofme-checkout-progress/);
assert.match(css, /\.jofme-checkout-grid/);
assert.match(css, /position:\s*sticky/);
assert.match(css, /@media \(min-width: 900px\)/);
assert.match(css, /\.woocommerce-cart \.cart-collaterals/);
assert.match(js, /jofme-quantity-step/);
assert.match(workflow, /checkout-ux\.cjs/);

console.log('PASS: cart/checkout jewellery layout + progress + payment/sidebar wiring');
