<?php
/**
 * Tax Calculator Plugin / Shortcode Container Slot.
 *
 * Integrates the verified Hakimi Law Associates Pakistan Income Tax Calculator
 * (Tax Years 2023–24 to 2026–27) scoped cleanly to `.hla-tax-calc`.
 *
 * @package HakimiLaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="hla-tax-calc" data-hla-calculator>
	<style>
		.hla-tax-calc {
			--hla-calc-blue: #00599B;
			--hla-calc-blue-dark: #003B69;
			--hla-calc-blue-deep: #061F36;
			--hla-calc-tint: #EAF3FA;
			--hla-calc-tint-2: #F5F9FC;
			--hla-calc-ink: #16232E;
			--hla-calc-muted: #5C7186;
			--hla-calc-line: #E3E8EC;
			--hla-calc-white: #FFFFFF;
			--hla-calc-shadow: 0 8px 28px rgba(6, 31, 54, 0.06);
			font-family: var(--hla-font-sans, 'Work Sans', sans-serif);
			color: var(--hla-calc-ink);
		}
		.hla-tax-calc * { box-sizing: border-box; }
		.hla-tax-calc .hla-calc-letterhead {
			display: flex;
			align-items: center;
			gap: 18px;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 2px solid var(--hla-calc-blue);
		}
		.hla-tax-calc .hla-calc-letterhead h2 {
			font-family: var(--hla-font-serif, 'Cal Sans', 'Work Sans', sans-serif);
			font-size: 1.75rem;
			font-weight: 400;
			letter-spacing: -0.01em;
			color: var(--hla-calc-blue-deep);
			margin: 0 0 4px;
		}
		.hla-tax-calc .hla-calc-letterhead p {
			font-size: 0.85rem;
			color: var(--hla-calc-muted);
			margin: 0;
			font-weight: 500;
		}
		.hla-tax-calc .income-type-toggle {
			display: flex;
			background: var(--hla-calc-white);
			border: 1.5px solid var(--hla-calc-line);
			border-radius: 6px;
			padding: 4px;
			margin-bottom: 16px;
			box-shadow: var(--hla-calc-shadow);
		}
		.hla-tax-calc .income-type-toggle button {
			flex: 1;
			border: none;
			background: transparent;
			padding: 12px 10px;
			font-family: inherit;
			font-size: 14px;
			font-weight: 700;
			color: var(--hla-calc-muted);
			border-radius: 4px;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.hla-tax-calc .income-type-toggle button.active {
			background: var(--hla-calc-blue-deep);
			color: #fff;
		}
		.hla-tax-calc .years {
			display: grid;
			grid-template-columns: repeat(4, 1fr);
			gap: 8px;
			margin-bottom: 22px;
		}
		@media (max-width: 600px) {
			.hla-tax-calc .years { grid-template-columns: repeat(2, 1fr); }
		}
		.hla-tax-calc .year-tab {
			background: var(--hla-calc-white);
			border: 1.5px solid var(--hla-calc-line);
			border-radius: 4px;
			padding: 11px 6px;
			text-align: center;
			cursor: pointer;
			transition: all 0.15s ease;
			user-select: none;
		}
		.hla-tax-calc .year-tab .yr { font-size: 14px; font-weight: 700; color: var(--hla-calc-ink); display: block; }
		.hla-tax-calc .year-tab .yr-label { font-size: 10px; color: var(--hla-calc-muted); text-transform: uppercase; letter-spacing: 0.04em; display: block; margin-top: 2px; }
		.hla-tax-calc .year-tab:hover { border-color: var(--hla-calc-blue); background: var(--hla-calc-tint-2); }
		.hla-tax-calc .year-tab.active {
			background: var(--hla-calc-blue);
			border-color: var(--hla-calc-blue);
			box-shadow: var(--hla-calc-shadow);
		}
		.hla-tax-calc .year-tab.active .yr,
		.hla-tax-calc .year-tab.active .yr-label { color: #fff; }
		.hla-tax-calc .calc-card {
			background: var(--hla-calc-white);
			border: 1px solid var(--hla-calc-line);
			border-radius: 4px;
			box-shadow: var(--hla-calc-shadow);
			padding: 28px;
			margin-bottom: 20px;
		}
		.hla-tax-calc .calc-card h3 {
			font-family: var(--hla-font-eyebrow, 'Manrope', sans-serif);
			font-size: 12px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.08em;
			color: var(--hla-calc-blue);
			margin: 0 0 18px;
		}
		.hla-tax-calc .summary-grid {
			display: grid;
			grid-template-columns: repeat(3, 1fr);
			gap: 16px;
			margin-bottom: 24px;
		}
		@media (max-width: 768px) {
			.hla-tax-calc .summary-grid { grid-template-columns: 1fr; }
		}
		.hla-tax-calc .summary-box {
			background: var(--hla-calc-tint-2);
			border: 1px solid var(--hla-calc-line);
			border-radius: 4px;
			padding: 20px 16px;
			text-align: center;
		}
		.hla-tax-calc .summary-box.gross { background: #fff; border-color: var(--hla-calc-blue); }
		.hla-tax-calc .summary-box.tax { background: #FFF0F0; border-color: #FFCCCC; }
		.hla-tax-calc .summary-box.net {
			background: linear-gradient(135deg, var(--hla-calc-blue) 0%, var(--hla-calc-blue-dark) 100%);
			color: #fff;
			border: none;
		}
		.hla-tax-calc .summary-label {
			font-size: 11px;
			text-transform: uppercase;
			letter-spacing: 0.06em;
			font-weight: 600;
			color: var(--hla-calc-muted);
			margin-bottom: 6px;
		}
		.hla-tax-calc .summary-box.net .summary-label { color: #C6DDF0; }
		.hla-tax-calc .summary-value { font-size: 22px; font-weight: 700; line-height: 1.2; }
		.hla-tax-calc .summary-sub { font-size: 13px; opacity: 0.9; margin-top: 4px; }
		.hla-tax-calc .mode-toggle {
			display: inline-flex;
			background: var(--hla-calc-tint);
			border-radius: 4px;
			padding: 3px;
			margin-bottom: 18px;
		}
		.hla-tax-calc .mode-toggle button {
			border: none;
			background: transparent;
			padding: 8px 18px;
			font-family: inherit;
			font-size: 13px;
			font-weight: 600;
			color: var(--hla-calc-muted);
			border-radius: 4px;
			cursor: pointer;
		}
		.hla-tax-calc .mode-toggle button.active { background: var(--hla-calc-blue); color: #fff; }
		.hla-tax-calc .input-row { margin-bottom: 16px; }
		.hla-tax-calc .input-row label {
			display: block;
			font-size: 12px;
			font-weight: 600;
			color: var(--hla-calc-muted);
			margin-bottom: 7px;
			text-transform: uppercase;
			letter-spacing: 0.04em;
		}
		.hla-tax-calc .amount-field {
			position: relative;
			display: flex;
			align-items: center;
			border: 1.5px solid var(--hla-calc-line);
			border-radius: 4px;
			background: var(--hla-calc-tint-2);
		}
		.hla-tax-calc .amount-field:focus-within { border-color: var(--hla-calc-blue); background: #fff; }
		.hla-tax-calc .amount-field span { padding: 0 4px 0 14px; font-weight: 600; color: var(--hla-calc-blue); font-size: 15px; }
		.hla-tax-calc .amount-field input {
			flex: 1;
			border: none;
			background: transparent;
			padding: 14px 14px 14px 6px;
			font-family: inherit;
			font-size: 20px;
			font-weight: 600;
			color: var(--hla-calc-ink);
			outline: none;
			width: 100%;
		}
		.hla-tax-calc .hint { font-size: 12px; color: var(--hla-calc-muted); margin-top: 7px; }
		.hla-tax-calc .calc-btn {
			width: 100%;
			background: var(--hla-calc-blue);
			color: #fff;
			border: none;
			border-radius: 4px;
			padding: 15px;
			font-family: inherit;
			font-size: 15px;
			font-weight: 700;
			cursor: pointer;
			transition: background-color 0.2s ease;
		}
		.hla-tax-calc .calc-btn:hover { background: var(--hla-calc-blue-dark); }
		.hla-tax-calc #results { display: none; }
		.hla-tax-calc .balance { margin: 4px 0 6px; }
		.hla-tax-calc .balance-label {
			display: flex;
			justify-content: space-between;
			font-size: 12px;
			font-weight: 600;
			color: var(--hla-calc-muted);
			margin-bottom: 8px;
		}
		.hla-tax-calc .balance-track {
			height: 14px;
			border-radius: 7px;
			overflow: hidden;
			display: flex;
			background: var(--hla-calc-line);
		}
		.hla-tax-calc .balance-net {
			background: linear-gradient(90deg, var(--hla-calc-blue) 0%, var(--hla-calc-blue-dark) 100%);
			height: 100%;
			transition: width 0.5s ease;
		}
		.hla-tax-calc .balance-tax {
			background: repeating-linear-gradient(135deg, #C9A227, #C9A227 6px, #D9B23E 6px, #D9B23E 12px);
			height: 100%;
			transition: width 0.5s ease;
		}
		.hla-tax-calc table { width: 100%; border-collapse: collapse; font-size: 13px; }
		.hla-tax-calc thead th {
			text-align: left;
			font-size: 11px;
			text-transform: uppercase;
			letter-spacing: 0.05em;
			color: var(--hla-calc-muted);
			font-weight: 600;
			padding: 9px 10px;
			border-bottom: 1.5px solid var(--hla-calc-line);
		}
		.hla-tax-calc thead th:last-child,
		.hla-tax-calc tbody td:last-child { text-align: right; }
		.hla-tax-calc tbody td {
			padding: 10px;
			border-bottom: 1px solid var(--hla-calc-line);
			color: var(--hla-calc-ink);
		}
		.hla-tax-calc tbody tr.applied { background: var(--hla-calc-tint-2); }
		.hla-tax-calc tbody tr.applied td:first-child {
			position: relative;
			font-weight: 600;
			padding-left: 18px;
		}
		.hla-tax-calc tbody tr.applied td:first-child::before {
			content: "";
			position: absolute;
			left: 0;
			top: 8px;
			bottom: 8px;
			width: 3px;
			background: var(--hla-calc-blue);
			border-radius: 2px;
		}
	</style>

	<div class="hla-calc-letterhead">
		<div>
			<h2>Salary &amp; Business Income Tax Calculator</h2>
			<p>Hakimi Law Associates &mdash; Pakistan Income Tax Reference Tool</p>
		</div>
	</div>

	<div class="income-type-toggle" id="incomeTypeToggle">
		<button type="button" class="active" data-type="salary">Salary Income</button>
		<!--<button type="button" data-type="business">Business Income</button>-->
	</div>

	<div class="years" id="yearTabs">
		<div class="year-tab active" data-year="2026-27"><span class="yr">2026–27</span><span class="yr-label">Tax Year</span></div>
		<div class="year-tab" data-year="2025-26"><span class="yr">2025–26</span><span class="yr-label">Tax Year</span></div>
		<div class="year-tab" data-year="2024-25"><span class="yr">2024–25</span><span class="yr-label">Tax Year</span></div>
		<div class="year-tab" data-year="2023-24"><span class="yr">2023–24</span><span class="yr-label">Tax Year</span></div>
	</div>

	<div class="calc-card">
		<h3 id="salaryCardTitle">Your Salary</h3>
		<div class="mode-toggle" id="modeToggle">
			<button type="button" class="active" data-mode="monthly">Monthly</button>
			<button type="button" data-mode="annual">Annual</button>
		</div>
		<div class="input-row">
			<label id="amountLabel" for="salaryInput">Gross Monthly Salary</label>
			<div class="amount-field">
				<span>PKR</span>
				<input type="text" inputmode="numeric" id="salaryInput" placeholder="e.g. 250,000">
			</div>
			<div class="hint" id="periodHint">Applicable slabs: Tax Year 2026–27 (1 July 2026 – 30 June 2027)</div>
		</div>
		<button type="button" class="calc-btn" id="calcBtn">Calculate Tax</button>
	</div>

	<div id="results">
		<div class="calc-card">
			<h3>Summary</h3>
			<div class="summary-grid" id="summaryGrid"></div>

			<div class="balance">
				<div class="balance-label">
					<span>Take-home vs. tax deducted</span>
					<span id="effRate">—</span>
				</div>
				<div class="balance-track">
					<div class="balance-net" id="barNet" style="width:100%"></div>
					<div class="balance-tax" id="barTax" style="width:0%"></div>
				</div>
			</div>
		</div>

		<div class="calc-card">
			<h3>Slab-wise Calculation</h3>
			<table>
				<thead>
					<tr><th>Annual Taxable Income</th><th>Rate</th><th>Tax on Slab</th></tr>
				</thead>
				<tbody id="slabBody"></tbody>
			</table>
		</div>
	</div>
</div>

<script>
(function () {
	const SLABS = {
		"2023-24": {
			label: "Tax Year 2023–24 (1 July 2023 – 30 June 2024)",
			salary: {
				brackets: [
					{min:0, max:600000, rate:0, base:0},
					{min:600000, max:1200000, rate:0.025, base:0},
					{min:1200000, max:2400000, rate:0.125, base:15000},
					{min:2400000, max:3600000, rate:0.225, base:165000},
					{min:3600000, max:6000000, rate:0.275, base:435000},
					{min:6000000, max:Infinity, rate:0.35, base:1095000}
				]
			},
			business: {
				brackets: [
					{min:0, max:600000, rate:0, base:0},
					{min:600000, max:800000, rate:0.075, base:0},
					{min:800000, max:1200000, rate:0.15, base:15000},
					{min:1200000, max:2400000, rate:0.20, base:75000},
					{min:2400000, max:3000000, rate:0.25, base:315000},
					{min:3000000, max:4000000, rate:0.30, base:465000},
					{min:4000000, max:Infinity, rate:0.35, base:765000}
				]
			}
		},
		"2024-25": {
			label: "Tax Year 2024–25 (1 July 2024 – 30 June 2025)",
			salary: {
				brackets: [
					{min:0, max:600000, rate:0, base:0},
					{min:600000, max:1200000, rate:0.05, base:0},
					{min:1200000, max:2200000, rate:0.15, base:30000},
					{min:2200000, max:3200000, rate:0.25, base:180000},
					{min:3200000, max:4100000, rate:0.30, base:430000},
					{min:4100000, max:Infinity, rate:0.35, base:700000}
				]
			},
			business: {
				brackets: [
					{min:0, max:600000, rate:0, base:0},
					{min:600000, max:1200000, rate:0.15, base:0},
					{min:1200000, max:1600000, rate:0.20, base:90000},
					{min:1600000, max:3200000, rate:0.30, base:170000},
					{min:3200000, max:5600000, rate:0.40, base:650000},
					{min:5600000, max:Infinity, rate:0.45, base:1610000}
				]
			}
		},
		"2025-26": {
			label: "Tax Year 2025–26 (1 July 2025 – 30 June 2026)",
			salary: {
				brackets: [
					{min:0, max:600000, rate:0, base:0},
					{min:600000, max:1200000, rate:0.01, base:0},
					{min:1200000, max:2200000, rate:0.11, base:6000},
					{min:2200000, max:3200000, rate:0.23, base:116000},
					{min:3200000, max:4100000, rate:0.30, base:346000},
					{min:4100000, max:Infinity, rate:0.35, base:616000}
				]
			},
			business: {
				brackets: [
					{min:0, max:600000, rate:0, base:0},
					{min:600000, max:1200000, rate:0.15, base:0},
					{min:1200000, max:1600000, rate:0.20, base:90000},
					{min:1600000, max:3200000, rate:0.30, base:170000},
					{min:3200000, max:5600000, rate:0.40, base:650000},
					{min:5600000, max:Infinity, rate:0.45, base:1610000}
				]
			}
		},
		"2026-27": {
			label: "Tax Year 2026–27 (1 July 2026 – 30 June 2027)",
			salary: {
				brackets: [
					{min:0, max:600000, rate:0, base:0},
					{min:600000, max:1200000, rate:0.01, base:0},
					{min:1200000, max:2200000, rate:0.11, base:6000},
					{min:2200000, max:3200000, rate:0.20, base:116000},
					{min:3200000, max:4100000, rate:0.25, base:316000},
					{min:4100000, max:5600000, rate:0.29, base:541000},
					{min:5600000, max:7000000, rate:0.32, base:976000},
					{min:7000000, max:Infinity, rate:0.35, base:1424000}
				]
			},
			business: {
				brackets: [
					{min:0, max:600000, rate:0, base:0},
					{min:600000, max:1200000, rate:0.15, base:0},
					{min:1200000, max:1600000, rate:0.20, base:90000},
					{min:1600000, max:3200000, rate:0.30, base:170000},
					{min:3200000, max:5600000, rate:0.40, base:650000},
					{min:5600000, max:Infinity, rate:0.45, base:1610000}
				]
			}
		}
	};

	let currentYear = "2026-27";
	let currentMode = "monthly";
	let currentIncomeType = "salary";

	const incomeTypeToggle = document.getElementById('incomeTypeToggle');
	const salaryCardTitle = document.getElementById('salaryCardTitle');
	const yearTabs = document.getElementById('yearTabs');
	const modeToggle = document.getElementById('modeToggle');
	const salaryInput = document.getElementById('salaryInput');
	const amountLabel = document.getElementById('amountLabel');
	const periodHint = document.getElementById('periodHint');
	const calcBtn = document.getElementById('calcBtn');
	const results = document.getElementById('results');

	function incomeTypeNoun() {
		return currentIncomeType === 'salary' ? 'Salary' : 'Business Income';
	}

	function updateLabels() {
		salaryCardTitle.textContent = 'Your ' + incomeTypeNoun();
		amountLabel.textContent = (currentMode === 'monthly' ? 'Gross Monthly ' : 'Gross Annual ') + incomeTypeNoun();
		salaryInput.placeholder = currentIncomeType === 'salary' ? 'e.g. 250,000' : 'e.g. 400,000';
	}

	incomeTypeToggle.addEventListener('click', (e) => {
		const btn = e.target.closest('button');
		if (!btn) return;
		document.querySelectorAll('#incomeTypeToggle button').forEach(b => b.classList.remove('active'));
		btn.classList.add('active');
		currentIncomeType = btn.dataset.type;
		updateLabels();
		if (results.style.display === 'block') calculate();
	});

	yearTabs.addEventListener('click', (e) => {
		const tab = e.target.closest('.year-tab');
		if (!tab) return;
		document.querySelectorAll('.year-tab').forEach(t => t.classList.remove('active'));
		tab.classList.add('active');
		currentYear = tab.dataset.year;
		periodHint.textContent = "Applicable slabs: " + SLABS[currentYear].label;
		if (results.style.display === 'block') calculate();
	});

	modeToggle.addEventListener('click', (e) => {
		const btn = e.target.closest('button');
		if (!btn) return;
		document.querySelectorAll('.mode-toggle button').forEach(b => b.classList.remove('active'));
		btn.classList.add('active');
		currentMode = btn.dataset.mode;
		updateLabels();
		if (results.style.display === 'block') calculate();
	});

	salaryInput.addEventListener('input', (e) => {
		let val = e.target.value.replace(/[^0-9]/g, '');
		e.target.value = val ? Number(val).toLocaleString('en-US') : '';
	});

	salaryInput.addEventListener('keydown', (e) => { if (e.key === 'Enter') calculate(); });
	calcBtn.addEventListener('click', calculate);

	function fmt(n) {
		return 'PKR ' + Math.round(n).toLocaleString('en-US');
	}

	function calculate() {
		const raw = salaryInput.value.replace(/,/g, '');
		const amount = parseFloat(raw);
		if (!amount || amount <= 0) return;

		if (typeof window.gtag === 'function') {
			window.gtag('event', 'calculator_use', { tax_year: currentYear, income_type: currentIncomeType, mode: currentMode });
		}

		const annualGross = currentMode === 'monthly' ? amount * 12 : amount;
		const brackets = SLABS[currentYear][currentIncomeType].brackets;

		let bracket = brackets[0];
		for (const b of brackets) {
			if (annualGross > b.min) bracket = b;
		}

		const annualTax = bracket.base + (annualGross - bracket.min) * bracket.rate;
		const monthlyTax = annualTax / 12;
		const annualNet = annualGross - annualTax;
		const monthlyNet = annualNet / 12;
		const effRate = annualGross > 0 ? (annualTax / annualGross) * 100 : 0;
		const noun = incomeTypeNoun();
		const periodLabel = currentMode === 'monthly' ? 'Monthly' : 'Annual';
		const mainAmount = currentMode === 'monthly' ? amount : annualGross;
		const mainTax = currentMode === 'monthly' ? monthlyTax : annualTax;
		const mainNet = currentMode === 'monthly' ? monthlyNet : annualNet;
		const monthlyGross = annualGross / 12;
		const subLabel = currentMode === 'monthly' ? 'Annual' : 'Monthly';
		const subAmount = currentMode === 'monthly' ? annualGross : monthlyGross;
		const subTax = currentMode === 'monthly' ? annualTax : monthlyTax;
		const subNet = currentMode === 'monthly' ? annualNet : monthlyNet;

		document.getElementById('summaryGrid').innerHTML = `
			<div class="summary-box gross">
				<div class="summary-label">Gross ${periodLabel} ${noun}</div>
				<div class="summary-value">${fmt(mainAmount)}</div>
				<div class="summary-sub">${subLabel}: ${fmt(subAmount)}</div>
			</div>
			<div class="summary-box tax">
				<div class="summary-label">${periodLabel} Income Tax</div>
				<div class="summary-value">${fmt(mainTax)}</div>
				<div class="summary-sub">${subLabel}: ${fmt(subTax)}</div>
			</div>
			<div class="summary-box net">
				<div class="summary-label">${periodLabel} ${noun} After Tax</div>
				<div class="summary-value">${fmt(mainNet)}</div>
				<div class="summary-sub">${subLabel}: ${fmt(subNet)}</div>
			</div>
		`;

		document.getElementById('effRate').textContent = effRate.toFixed(1) + '% effective rate';

		const netPct = Math.max(0, Math.min(100, 100 - effRate));
		document.getElementById('barNet').style.width = netPct + '%';
		document.getElementById('barTax').style.width = (100 - netPct) + '%';

		const tbody = document.getElementById('slabBody');
		tbody.innerHTML = '';
		brackets.forEach(b => {
			const isApplied = b === bracket;
			const rangeText = b.max === Infinity
				? `Above ${fmt(b.min).replace('PKR ', '')}`
				: `${fmt(b.min).replace('PKR ', '')} – ${fmt(b.max).replace('PKR ', '')}`;
			const rateText = b.rate === 0 ? 'Exempt' : (b.rate * 100).toFixed(1).replace(/\.0$/, '') + '%';
			const taxOnSlab = isApplied ? fmt(annualTax) : '—';

			const tr = document.createElement('tr');
			if (isApplied) tr.className = 'applied';
			tr.innerHTML = `<td class="mono">${rangeText}</td><td>${rateText}</td><td class="mono">${taxOnSlab}</td>`;
			tbody.appendChild(tr);
		});

		results.style.display = 'block';
		results.scrollIntoView({ behavior: 'smooth' });
	}

	updateLabels();
})();
</script>
