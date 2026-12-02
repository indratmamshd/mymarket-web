<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyMarket — One tool to Manage Your Business</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
/* ===== Dasar ===== */
:root {
    --orange: #ff9f43;
    --orange-dark: #ff8a1f;
    --amber: #ffbc5e;
    --peach: #ffdfaa;
    --cream: #fff6ec;
    --soft: #fff0dc;
    --brown: #2b1d12;
    --text: #1c1a18;
    --muted: #7d766f;
    --line: #eeeae6;
    --green: #1f8a4c;
    --red: #cc3333;
    --serif: "Instrument Serif", Georgia, serif;
    --sans: "Inter", system-ui, sans-serif;
    --nav-h: 76px;
}

* { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }
body { font-family: var(--sans); color: var(--text); background: #fff; line-height: 1.5; }
a { color: inherit; text-decoration: none; }
ol, ul { list-style: none; }
button { font: inherit; color: inherit; cursor: pointer; }
.container { width: min(1120px, 100% - 48px); margin-inline: auto; }
h1, h2, .serif { font-family: var(--serif); font-weight: 400; }

/* ===== Navbar ===== */
.navbar { position: sticky; top: 0; z-index: 10; background: #fff; border-bottom: 1px solid #ddd; }
.navbar-inner { min-height: var(--nav-h); display: flex; align-items: center; justify-content: space-between; gap: 24px; }
.brand { font-size: 1.35rem; font-weight: 500; }
.nav-links { display: flex; gap: 36px; }
.nav-links a { padding: 4px 0; border-bottom: 3px solid transparent; white-space: nowrap; }
.nav-links a.active, .nav-links a:hover { border-bottom-color: var(--amber); }
.nav-auth { display: flex; align-items: center; gap: 14px; white-space: nowrap; }
.btn { display: inline-block; border: 0; border-radius: 10px; padding: 8px 18px; background: var(--amber); font-weight: 500; }
.btn:hover { background: var(--orange); }

/* ===== Section umum ===== */
section { scroll-margin-top: var(--nav-h); }
.section { padding: 56px 0 72px; }
.section-orange { background: var(--orange); }
.section-rounded { border-radius: 14px 14px 0 0; }
.section-cream { background: var(--cream); }
.section h2:not(.tag) { font-size: clamp(2.2rem, 5vw, 3.5rem); line-height: 1.1; margin: 14px 0 8px; }
.lead { font-family: var(--serif); font-size: clamp(1.25rem, 2.4vw, 1.65rem); margin-bottom: 32px; }
.lead-sans { font-family: var(--sans); font-size: 1rem; color: #5d554e; }
.tag { display: inline-block; border-radius: 8px; padding: 4px 16px; font-family: var(--sans); font-size: .95rem; font-weight: 500; }
.tag-white { background: #fff; }
.tag-orange { background: var(--orange); }
.card { background: #fff; border-radius: 14px; }
.note { display: block; margin-top: 14px; font-size: .75rem; color: var(--muted); }
.note-right { text-align: right; }

/* ===== Hero ===== */
.hero { min-height: calc(80vh - var(--nav-h)); display: grid; place-items: center; text-align: center; padding: 80px 0; }
.hero h1 { font-size: clamp(2.6rem, 7vw, 4.5rem); line-height: 1.3; }
.hero p { font-family: var(--serif); font-size: 1.25rem; max-width: 560px; margin: 20px auto 0; }

/* ===== Langkah & panel ===== */
.split { display: grid; grid-template-columns: minmax(0, 5fr) minmax(0, 8fr); gap: 40px; align-items: start; }
.split-pricing { gap: 24px; align-items: stretch; grid-template-columns: minmax(0, 2fr) minmax(0, 3fr); }
.steps { display: grid; gap: 16px; align-content: start; }
.steps .card { padding: 20px 22px; }
.steps h3 { display: flex; align-items: center; gap: 12px; font-size: 1.3rem; font-weight: 500; }
.steps h3 + p { margin-top: 8px; }
.num { flex: none; display: grid; place-items: center; width: 34px; height: 34px; border-radius: 8px; background: var(--amber); font-family: var(--serif); font-size: 1.3rem; font-weight: 700; }
.panel { padding: 24px; min-width: 0; }
.panel-pricing { display: flex; flex-direction: column; }

/* ===== Tabel ===== */
.table-wrap { overflow-x: auto; }
.table { width: 100%; border-collapse: collapse; text-align: left; font-size: .9rem; }
.table th { padding: 12px; font-size: .8rem; font-weight: 500; color: var(--muted); border-bottom: 1px solid var(--line); }
.table td { padding: 20px 12px; border-bottom: 1px solid var(--line); }
.pill { display: inline-block; padding: 4px 12px; border-radius: 999px; background: var(--soft); font-size: .8rem; font-weight: 600; white-space: nowrap; }
.gain { color: var(--green); font-weight: 600; }
.loss { color: var(--red); font-weight: 600; }

/* ===== Ingredients ===== */
.toolbar { display: flex; flex-wrap: wrap; align-items: center; gap: 16px; margin: 20px 0 24px; }
.select { background: #fff; border: 1px solid #ddd6cf; border-radius: 10px; padding: 9px 16px; }
.target { color: var(--muted); }
.btn-add { margin-left: auto; }
.table-ingredients { min-width: 820px; }
.table-ingredients thead { background: var(--soft); }
.table-ingredients th { color: var(--text); font-weight: 600; }
.actions { white-space: nowrap; }
.btn-sm { background: #fff; border: 1px solid #ddd6cf; border-radius: 7px; padding: 4px 12px; font-size: .8rem; margin-right: 8px; }
.btn-delete { color: var(--red); background: #fff1f0; border-color: #f3c8c4; }

/* ===== Statistik ===== */
.stats { display: flex; flex-wrap: wrap; gap: 14px; }
.stats-end { justify-content: flex-end; margin-top: 24px; }
.stats-bottom { margin-top: auto; padding-top: 28px; }
.stats-bottom .stat { flex: 1; }
.stat { background: var(--soft); border-radius: 12px; padding: 14px 20px; min-width: 180px; }
.stat span { display: block; font-size: .8rem; color: var(--muted); }
.stat strong { font-size: 1.6rem; }

/* ===== Daftar label–nilai ===== */
.rows { margin-top: 12px; font-size: .9rem; }
.rows div { display: flex; justify-content: space-between; gap: 12px; padding: 2px 0; }
.rows dt { color: #5d554e; }
.rows .total { margin-top: 8px; padding-top: 8px; border-top: 1.5px solid var(--text); font-weight: 700; }
.rows .total dt { color: var(--text); }
.rows-lined div { padding: 9px 0; border-bottom: 1px solid var(--line); }
.rows-lined dd { font-weight: 700; }
.price { margin-top: 10px; font-size: 2.4rem; font-weight: 700; line-height: 1.1; }
.price span { font-size: .95rem; font-weight: 400; }

/* ===== Other ===== */
.other-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 20px; }
.box { padding: 24px; box-shadow: 0 6px 20px rgba(80, 45, 10, .06); }
.box h3 { font-size: 1.9rem; line-height: 1.2; }
.muted { font-size: .85rem; color: var(--muted); }
.box-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; }

.recipe { display: grid; grid-template-columns: 90px 90px minmax(40px, 1fr) 70px; align-items: center; gap: 12px; padding: 16px 0; border-bottom: 1px solid var(--line); font-size: .9rem; }
.recipe > :last-child { text-align: right; }
.recipe-head { display: flex; justify-content: space-between; font-size: .75rem; color: var(--muted); padding: 18px 0 6px; }
.recipe small { color: var(--muted); }
.bar { height: 7px; border-radius: 99px; background: var(--soft); overflow: hidden; }
.bar i { display: block; height: 100%; border-radius: 99px; background: var(--orange); }
.recipe-total { display: flex; justify-content: space-between; gap: 12px; padding-top: 16px; font-size: .9rem; }

.expenses { background: var(--brown); color: #fff; }
.expenses .muted, .expenses small { color: #bfb0a2; }
.expense-total { font-size: 2.6rem; font-weight: 700; margin: 6px 0 10px; }
.stack { display: flex; gap: 4px; height: 10px; margin-bottom: 10px; }
.stack i { border-radius: 99px; }
.c1 { background: var(--orange-dark); }
.c2 { background: var(--amber); }
.c3 { background: var(--peach); }
.expenses li { display: flex; align-items: center; gap: 12px; padding: 12px 0; border-bottom: 1px solid #46352a; font-size: .9rem; }
.expenses li:last-child { border-bottom: 0; }
.expenses li div { flex: 1; }
.expenses small { display: block; font-size: .75rem; }
.dot { width: 10px; height: 10px; border-radius: 50%; }

.simulation { grid-column: 1 / -1; display: grid; grid-template-columns: 1fr 1.7fr 1fr; gap: 32px; }
.sim-info .rows { margin-top: 20px; }

/* Grafik batang: garis nol berada 96px dari bawah area batang */
.chart { display: grid; grid-template-columns: repeat(4, 1fr); min-width: 0; }
.col { position: relative; min-height: 246px; }
.col::before { content: ""; position: absolute; left: 0; right: 0; bottom: 96px; height: 1px; background: #d9cfc5; }
.col i { position: absolute; left: 50%; transform: translateX(-50%); width: min(46px, 70%); height: calc(var(--h) * 1px); bottom: 96px; border-radius: 6px 6px 0 0; }
.col .val { position: absolute; width: 100%; text-align: center; bottom: calc(102px + var(--h) * 1px); font-size: .75rem; font-weight: 700; }
.col small { position: absolute; bottom: 0; width: 100%; text-align: center; font-size: .72rem; color: var(--muted); }
.negative i { bottom: calc(96px - var(--h) * 1px); background: #d9776a; border-radius: 0 0 6px 6px; }
.negative .val { bottom: calc(74px - var(--h) * 1px); }
.zero i { background: #c9bdb0; }
.mid i { background: var(--amber); }
.high i { background: var(--orange-dark); }

.sim-result { background: var(--orange); border-radius: 12px; padding: 24px 20px; display: flex; flex-direction: column; justify-content: center; }
.sim-result > span { font-size: .85rem; }
.sim-result > strong { font-size: 2.3rem; line-height: 1.2; }
.sim-result .rows div { border-color: rgba(43, 29, 18, .18); }
.sim-result dt { color: var(--text); }

/* ===== Responsif ===== */
@media (max-width: 900px) {
    :root { --nav-h: 108px; }
    .navbar-inner { flex-wrap: wrap; row-gap: 8px; padding: 12px 0 6px; }
    .nav-links { order: 3; width: 100%; gap: 24px; overflow-x: auto; font-size: .92rem; }
    .split, .split-pricing, .other-grid, .simulation { grid-template-columns: minmax(0, 1fr); }
}

@media (max-width: 560px) {
    .container { width: calc(100% - 32px); }
    .btn-add { margin-left: 0; }
    .panel, .box { padding: 16px; }
    .stats-end .stat { flex: 1; }
    .nav-links { gap: 0; justify-content: space-between; font-size: .85rem; }
    .panel-pricing .table { font-size: .78rem; }
    .panel-pricing .table th, .panel-pricing .table td { padding-inline: 4px; }
    .panel-pricing .pill { padding-inline: 8px; font-size: .72rem; }
    .recipe { grid-template-columns: 76px 76px minmax(20px, 1fr) 58px; gap: 8px; font-size: .82rem; }
    .col .val { font-size: .64rem; }
    .expense-total { font-size: 2.1rem; }
}
</style>
</head>
<body>

    <!-- ===== Navbar ===== -->
    <header class="navbar">
        <div class="container navbar-inner">
            <a href="#home" class="brand">MyMarket</a>
            <nav class="nav-links">
                <a href="#home" class="active">Home</a>
                <a href="#products">Products</a>
                <a href="#ingredients">Ingredients</a>
                <a href="#pricing">Pricing</a>
                <a href="#other">Other</a>
            </nav>
            <div class="nav-auth">
<a href="{{ route('login') }}">Sign In</a>
<a href="{{ route('register') }}" class="btn btn-signup">Sign Up</a>
            </div>
        </div>
    </header>

    <main>
        <!-- ===== Home ===== -->
        <section id="home" class="hero">
            <div class="container">
                <h1>One tool to Manage<br>Your Business</h1>
                <p>MyMarket helps sellers work faster, smarter and more efficiently, delivering the visibility and data-driven insights to boost sales and manage inventory.</p>
            </div>
        </section>

        <!-- ===== Products ===== -->
        <section id="products" class="section section-orange section-rounded">
            <div class="container">
                <span class="tag tag-white">Products</span>
                <h2>Plan every Production run</h2>
                <p class="lead">Add the products you sell and set a target quantity for each production.</p>

                <div class="split">
                    <ol class="steps">
                        <li class="card">
                            <h3><span class="num">1</span> Add Products</h3>
                            <p>Save each product with its name and description.</p>
                        </li>
                        <li class="card">
                            <h3><span class="num">2</span> Set Batch Targets</h3>
                            <p>Decide how many units to make in each production.</p>
                        </li>
                        <li class="card">
                            <h3><span class="num">3</span> Connect to Ingredients</h3>
                        </li>
                    </ol>

                    <div class="card panel">
                        <div class="table-wrap">
                            <table class="table">
                                <thead>
                                    <tr><th>Product</th><th>Target per batch</th><th>Description</th></tr>
                                </thead>
                                <tbody>
                                    <tr><td><strong>Chocolate Cookies</strong></td><td><span class="pill">100</span></td><td>Crunchy cookies with chocolate chips</td></tr>
                                    <tr><td><strong>Banana Chips</strong></td><td><span class="pill">150</span></td><td>Sweet and crispy banana snack</td></tr>
                                    <tr><td><strong>Iced Coffee</strong></td><td><span class="pill">80</span></td><td>Bottled milk coffee</td></tr>
                                </tbody>
                            </table>
                        </div>
                        <small class="note">Sample data</small>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== Ingredients ===== -->
        <section id="ingredients" class="section">
            <div class="container">
                <h2 class="tag tag-orange">Ingredients</h2>

                <div class="toolbar">
                    <button type="button" class="select">Product: <strong>Chocolate Cookies</strong> ▾</button>
                    <span class="target">Target: 100 packs per batch</span>
                    <button type="button" class="btn btn-add">+ Add ingredient</button>
                </div>

                <div class="table-wrap">
                    <table class="table table-ingredients">
                        <thead>
                            <tr>
                                <th>Ingredient</th><th>Purchase qty</th><th>Purchase price</th>
                                <th>Per pack</th><th>Used per batch</th><th>Cost used</th><th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Flour</strong></td><td>1.000 g</td><td>Rp12.000</td><td>50 g</td><td>5.000 g</td><td><strong>Rp60.000</strong></td>
                                <td class="actions"><button type="button" class="btn-sm">Edit</button><button type="button" class="btn-sm btn-delete">Delete</button></td>
                            </tr>
                            <tr>
                                <td><strong>Sugar</strong></td><td>1.000 g</td><td>Rp18.000</td><td>20 g</td><td>2.000 g</td><td><strong>Rp36.000</strong></td>
                                <td class="actions"><button type="button" class="btn-sm">Edit</button><button type="button" class="btn-sm btn-delete">Delete</button></td>
                            </tr>
                            <tr>
                                <td><strong>Chocolate</strong></td><td>500 g</td><td>Rp40.000</td><td>15 g</td><td>1.500 g</td><td><strong>Rp120.000</strong></td>
                                <td class="actions"><button type="button" class="btn-sm">Edit</button><button type="button" class="btn-sm btn-delete">Delete</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="stats stats-end">
                    <div class="stat"><span>Ingredient cost per batch</span><strong>Rp216.000</strong></div>
                    <div class="stat"><span>Ingredient cost per pack</span><strong>Rp2.160</strong></div>
                </div>
                <small class="note">Sample data</small>
            </div>
        </section>

        <!-- ===== Pricing ===== -->
        <section id="pricing" class="section section-orange">
            <div class="container">
                <span class="tag tag-white">Pricing</span>
                <h2>Price every Product right</h2>
                <p class="lead">Calculate your HPP, set a profit margin and get a recommended selling price.</p>

                <div class="split split-pricing">
                    <ol class="steps">
                        <li class="card">
                            <h3><span class="num">1</span> Calculate HPP</h3>
                            <dl class="rows">
                                <div><dt>Ingredients</dt><dd>Rp216.000</dd></div>
                                <div><dt>Packaging</dt><dd>Rp100.000</dd></div>
                                <div><dt>Labor</dt><dd>Rp100.000</dd></div>
                                <div><dt>Overhead</dt><dd>Rp34.000</dd></div>
                                <div class="total"><dt>Total HPP</dt><dd>Rp450.000</dd></div>
                            </dl>
                        </li>
                        <li class="card">
                            <h3><span class="num">2</span> Set Profit Target</h3>
                            <dl class="rows">
                                <div><dt>Production quantity</dt><dd>100 packs</dd></div>
                                <div><dt>Desired profit margin</dt><dd>40%</dd></div>
                            </dl>
                        </li>
                        <li class="card">
                            <h3><span class="num">3</span> Recommended Price</h3>
                            <p class="price">Rp7.500 <span>/ pack</span></p>
                            <dl class="rows">
                                <div><dt>HPP per pack</dt><dd>Rp4.500</dd></div>
                                <div><dt>Profit per pack</dt><dd>Rp3.000</dd></div>
                            </dl>
                        </li>
                    </ol>

                    <div class="card panel panel-pricing">
                        <div class="table-wrap">
                            <table class="table">
                                <thead>
                                    <tr><th>Sold</th><th>Revenue</th><th>Profit / loss</th><th>Margin</th></tr>
                                </thead>
                                <tbody>
                                    <tr><td><span class="pill">40 packs</span></td><td>Rp300.000</td><td class="loss">−Rp150.000</td><td class="loss">−50%</td></tr>
                                    <tr><td><span class="pill">60 packs</span></td><td>Rp450.000</td><td>Rp0</td><td>0%</td></tr>
                                    <tr><td><span class="pill">80 packs</span></td><td>Rp600.000</td><td class="gain">Rp150.000</td><td class="gain">25%</td></tr>
                                    <tr><td><span class="pill">100 packs</span></td><td>Rp750.000</td><td class="gain">Rp300.000</td><td class="gain">40%</td></tr>
                                </tbody>
                            </table>
                        </div>
                        <small class="note">Sample data · Chocolate Cookies, 100 packs produced at Rp7.500</small>

                        <div class="stats stats-bottom">
                            <div class="stat"><span>Profit per batch</span><strong>Rp300.000</strong></div>
                            <div class="stat"><span>Break-even</span><strong>60 packs</strong></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== Other ===== -->
        <section id="other" class="section section-cream">
            <div class="container">
                <span class="tag tag-orange">Other</span>
                <h2>Everything behind every batch</h2>
                <p class="lead lead-sans">Recipes, expenses and profit simulations in one place.</p>

                <div class="other-grid">
                    <!-- Product Recipes -->
                    <article class="card box">
                        <div class="box-head">
                            <div>
                                <h3 class="serif">Product Recipes</h3>
                                <p class="muted">Chocolate Cookies</p>
                            </div>
                            <span class="pill">100 packs made</span>
                        </div>
                        <div class="recipe recipe-head"><span>Ingredient and grams per pack</span><span>Total used</span></div>
                        <div class="recipe">
                            <strong>Flour</strong><span><b>50 g</b> <small>/ pack</small></span>
                            <span class="bar"><i style="width:100%"></i></span><strong>5.000 g</strong>
                        </div>
                        <div class="recipe">
                            <strong>Sugar</strong><span><b>20 g</b> <small>/ pack</small></span>
                            <span class="bar"><i style="width:40%"></i></span><strong>2.000 g</strong>
                        </div>
                        <div class="recipe">
                            <strong>Chocolate</strong><span><b>15 g</b> <small>/ pack</small></span>
                            <span class="bar"><i style="width:30%"></i></span><strong>1.500 g</strong>
                        </div>
                        <div class="recipe-total"><strong>Total ingredients · 85 g per pack</strong><strong>8.500 g</strong></div>
                    </article>

                    <!-- Expenses -->
                    <article class="card box expenses">
                        <h3 class="serif">Expenses</h3>
                        <p class="muted">Per batch, excluding ingredients</p>
                        <p class="expense-total">Rp234.000</p>
                        <div class="stack" aria-hidden="true">
                            <i class="c1" style="flex:100"></i><i class="c2" style="flex:100"></i><i class="c3" style="flex:34"></i>
                        </div>
                        <ul>
                            <li><i class="dot c1"></i><div><strong>Packaging</strong><small>Rp1.000 per pack</small></div><strong>Rp100.000</strong></li>
                            <li><i class="dot c2"></i><div><strong>Labor</strong><small>Per batch</small></div><strong>Rp100.000</strong></li>
                            <li><i class="dot c3"></i><div><strong>Overhead</strong><small>Gas and electricity</small></div><strong>Rp34.000</strong></li>
                        </ul>
                    </article>

                    <!-- Profit Simulations -->
                    <article class="card box simulation">
                        <div class="sim-info">
                            <h3 class="serif">Profit Simulations</h3>
                            <p class="muted">See the result before you produce.</p>
                            <dl class="rows rows-lined">
                                <div><dt>Production</dt><dd>100 packs</dd></div>
                                <div><dt>Selling price</dt><dd>Rp7.500</dd></div>
                                <div><dt>Total HPP</dt><dd>Rp450.000</dd></div>
                            </dl>
                        </div>

                        <!-- Variabel h = tinggi batang dalam px (Rp3.000 = 1px) -->
                        <div class="chart" role="img" aria-label="Profit: 40 sold minus Rp150.000, 60 sold Rp0, 80 sold Rp150.000, 100 sold Rp300.000">
                            <div class="col negative" style="--h:50"><span class="val">−Rp150.000</span><i></i><small>40 sold</small></div>
                            <div class="col zero" style="--h:2"><span class="val">Rp0</span><i></i><small>60 sold</small></div>
                            <div class="col mid" style="--h:50"><span class="val">+Rp150.000</span><i></i><small>80 sold</small></div>
                            <div class="col high" style="--h:100"><span class="val">+Rp300.000</span><i></i><small>100 sold</small></div>
                        </div>

                        <div class="sim-result">
                            <span>Profit if all 100 sell</span>
                            <strong>Rp300.000</strong>
                            <dl class="rows rows-lined">
                                <div><dt>Profit margin</dt><dd>40%</dd></div>
                                <div><dt>Break-even</dt><dd>60 packs</dd></div>
                            </dl>
                        </div>
                    </article>
                </div>
                <small class="note note-right">Sample data</small>
            </div>
        </section>
    </main>

    <script>
// Menggeser garis bawah menu sesuai section yang sedang dilihat
const menu = document.querySelectorAll('.nav-links a');
const bagian = document.querySelectorAll('main section[id]');

function tandaiMenuAktif() {
    const batas = document.querySelector('.navbar').offsetHeight + 120;
    let idAktif = bagian[0].id;

    bagian.forEach((section) => {
        if (section.getBoundingClientRect().top <= batas) idAktif = section.id;
    });

    // Di ujung bawah halaman, aktifkan menu terakhir
    if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 2) {
        idAktif = bagian[bagian.length - 1].id;
    }

    menu.forEach((link) => {
        link.classList.toggle('active', link.getAttribute('href') === '#' + idAktif);
    });
}

window.addEventListener('scroll', tandaiMenuAktif, { passive: true });
tandaiMenuAktif();
</script>
</body>
</html>
