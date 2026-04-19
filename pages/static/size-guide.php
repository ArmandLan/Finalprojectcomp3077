<?php
/**
 * SoleMate - Size Guide
 * Interactive shoe size guide with measurement tool
 */

require_once '../../includes/auth.php';

$page_title = 'Size Guide - SoleMate';
$meta_description = 'Find your perfect fit with SoleMate\'s shoe size guide. Measure your feet and convert sizes for men, women, and kids.';
?>

<?php include '../../includes/header.php'; ?>

<div class="size-guide-page">
    <div class="container">
        <div class="size-header">
            <h1>Shoe Size Guide</h1>
            <p>Find your perfect fit with our comprehensive size guide</p>
        </div>
        
        <!-- Interactive Size Tool -->
        <div class="size-tool">
            <h2><i class="fas fa-ruler"></i> Interactive Size Calculator</h2>
            <div class="size-calculator">
                <div class="calculator-form">
                    <div class="form-group">
                        <label>Measure your foot length (cm):</label>
                        <input type="number" id="footLength" step="0.1" placeholder="Enter cm">
                    </div>
                    <div class="form-group">
                        <label>Select category:</label>
                        <select id="sizeCategory">
                            <option value="men">Men</option>
                            <option value="women">Women</option>
                            <option value="kids">Kids</option>
                        </select>
                    </div>
                    <button onclick="calculateSize()" class="btn-calculate">Find My Size</button>
                </div>
                <div class="calculator-result" id="sizeResult" style="display: none;">
                    <h3>Your Recommended Size:</h3>
                    <div class="result-size" id="resultSize">-</div>
                    <p id="sizeNote"></p>
                </div>
            </div>
        </div>
        
        <!-- Size Charts -->
        <div class="size-charts">
            <!-- Men's Size Chart -->
            <div class="size-chart" id="menChart">
                <h2>Men's Shoe Size Chart</h2>
                <table class="size-table">
                    <thead>
                        <tr><th>US Size</th><th>UK Size</th><th>EU Size</th><th>Foot Length (cm)</th><th>Foot Length (inches)</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>6</td><td>5.5</td><td>39</td><td>24.1</td><td>9.5</td></tr>
                        <tr><td>6.5</td><td>6</td><td>39.5</td><td>24.6</td><td>9.7</td></tr>
                        <tr><td>7</td><td>6.5</td><td>40</td><td>25.0</td><td>9.8</td></tr>
                        <tr><td>7.5</td><td>7</td><td>40.5</td><td>25.4</td><td>10.0</td></tr>
                        <tr><td>8</td><td>7.5</td><td>41</td><td>25.9</td><td>10.2</td></tr>
                        <tr><td>8.5</td><td>8</td><td>42</td><td>26.3</td><td>10.4</td></tr>
                        <tr><td>9</td><td>8.5</td><td>42.5</td><td>26.7</td><td>10.5</td></tr>
                        <tr><td>9.5</td><td>9</td><td>43</td><td>27.1</td><td>10.7</td></tr>
                        <tr><td>10</td><td>9.5</td><td>44</td><td>27.6</td><td>10.9</td></tr>
                        <tr><td>10.5</td><td>10</td><td>44.5</td><td>28.0</td><td>11.0</td></tr>
                        <tr><td>11</td><td>10.5</td><td>45</td><td>28.4</td><td>11.2</td></tr>
                        <tr><td>12</td><td>11.5</td><td>46</td><td>29.3</td><td>11.5</td></tr>
                        <tr><td>13</td><td>12.5</td><td>47</td><td>30.2</td><td>11.9</td></tr>
                    </tbody>
                </table>
            </div>
            
            <!-- Women's Size Chart -->
            <div class="size-chart" id="womenChart">
                <h2>Women's Shoe Size Chart</h2>
                <table class="size-table">
                    <thead>
                        <tr><th>US Size</th><th>UK Size</th><th>EU Size</th><th>Foot Length (cm)</th><th>Foot Length (inches)</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>5</td><td>3</td><td>35.5</td><td>21.6</td><td>8.5</td></tr>
                        <tr><td>5.5</td><td>3.5</td><td>36</td><td>22.1</td><td>8.7</td></tr>
                        <tr><td>6</td><td>4</td><td>36.5</td><td>22.5</td><td>8.9</td></tr>
                        <tr><td>6.5</td><td>4.5</td><td>37</td><td>22.9</td><td>9.0</td></tr>
                        <tr><td>7</td><td>5</td><td>38</td><td>23.3</td><td>9.2</td></tr>
                        <tr><td>7.5</td><td>5.5</td><td>38.5</td><td>23.7</td><td>9.3</td></tr>
                        <tr><td>8</td><td>6</td><td>39</td><td>24.1</td><td>9.5</td></tr>
                        <tr><td>8.5</td><td>6.5</td><td>40</td><td>24.6</td><td>9.7</td></tr>
                        <tr><td>9</td><td>7</td><td>40.5</td><td>25.0</td><td>9.8</td></tr>
                        <tr><td>9.5</td><td>7.5</td><td>41</td><td>25.4</td><td>10.0</td></tr>
                        <tr><td>10</td><td>8</td><td>41.5</td><td>25.8</td><td>10.2</td></tr>
                        <tr><td>10.5</td><td>8.5</td><td>42</td><td>26.2</td><td>10.3</td></tr>
                        <tr><td>11</td><td>9</td><td>43</td><td>26.7</td><td>10.5</td></tr>
                    </tbody>
                </table>
            </div>
            
            <!-- Kids' Size Chart -->
            <div class="size-chart" id="kidsChart">
                <h2>Kids' Shoe Size Chart</h2>
                <table class="size-table">
                    <thead>
                        <tr><th>US Size</th><th>UK Size</th><th>EU Size</th><th>Foot Length (cm)</th><th>Age Range</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>8C</td><td>7.5</td><td>24</td><td>14.6</td><td>12-18 months</td></tr>
                        <tr><td>9C</td><td>8.5</td><td>25</td><td>15.2</td><td>18-24 months</td></tr>
                        <tr><td>10C</td><td>9.5</td><td>27</td><td>16.5</td><td>2-3 years</td></tr>
                        <tr><td>11C</td><td>10.5</td><td>28</td><td>17.1</td><td>3-4 years</td></tr>
                        <tr><td>12C</td><td>11.5</td><td>29</td><td>17.8</td><td>4-5 years</td></tr>
                        <tr><td>13C</td><td>12.5</td><td>31</td><td>18.4</td><td>5-6 years</td></tr>
                        <tr><td>1Y</td><td>13.5</td><td>32</td><td>19.1</td><td>6-7 years</td></tr>
                        <tr><td>2Y</td><td>1.5</td><td>33</td><td>19.7</td><td>7-8 years</td></tr>
                        <tr><td>3Y</td><td>2.5</td><td>34</td><td>20.3</td><td>8-9 years</td></tr>
                        <tr><td>4Y</td><td>3.5</td><td>36</td><td>21.0</td><td>9-10 years</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- How to Measure Guide -->
        <div class="measure-guide">
            <h2><i class="fas fa-foot"></i> How to Measure Your Feet</h2>
            <div class="measure-steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h3>Prepare</h3>
                        <p>Place a piece of paper on a hard floor against a wall. Wear the socks you plan to wear with your new shoes.</p>
                    </div>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h3>Trace</h3>
                        <p>Stand with your heel against the wall. Trace the outline of your foot holding the pen straight up.</p>
                    </div>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h3>Measure</h3>
                        <p>Measure the length from heel to longest toe. Do this for both feet - they may differ!</p>
                    </div>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h3>Find Your Size</h3>
                        <p>Use the largest measurement and match it to our size chart above.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Fit Tips -->
        <div class="fit-tips">
            <h2><i class="fas fa-lightbulb"></i> Fit Tips</h2>
            <div class="tips-grid">
                <div class="tip">
                    <i class="fas fa-clock"></i>
                    <h3>Measure Later in the Day</h3>
                    <p>Feet swell throughout the day. Measure in the afternoon or evening for the most accurate size.</p>
                </div>
                <div class="tip">
                    <i class="fas fa-socks"></i>
                    <h3>Wear Your Socks</h3>
                    <p>Always measure with the socks you plan to wear with your shoes.</p>
                </div>
                <div class="tip">
                    <i class="fas fa-ruler-combined"></i>
                    <h3>Measure Both Feet</h3>
                    <p>One foot is often larger. Always buy for your larger foot.</p>
                </div>
                <div class="tip">
                    <i class="fas fa-thumbtack"></i>
                    <h3>Allow Room</h3>
                    <p>There should be about a thumb's width of space between your longest toe and the end of the shoe.</p>
                </div>
            </div>
        </div>
        
        <!-- Brand-Specific Notes -->
        <div class="brand-notes">
            <h2><i class="fas fa-tag"></i> Brand-Specific Sizing</h2>
            <div class="brand-grid">
                <div class="brand-note">
                    <strong>Nike:</strong> True to size for most styles. Air Max runs slightly narrow.
                </div>
                <div class="brand-note">
                    <strong>Adidas:</strong> Runs half size small. Size up for Ultraboost models.
                </div>
                <div class="brand-note">
                    <strong>Puma:</strong> True to size. Suede styles fit comfortably.
                </div>
                <div class="brand-note">
                    <strong>New Balance:</strong> True to size. Wide widths available.
                </div>
                <div class="brand-note">
                    <strong>Timberland:</strong> Runs half size large for boots. Size down.
                </div>
                <div class="brand-note">
                    <strong>Clarks:</strong> True to size. Known for comfortable fit.
                </div>
            </div>
        </div>
        
        <!-- Need Help -->
        <div class="size-help">
            <h3>Still not sure about your size?</h3>
            <p>Contact our fit experts for personalized assistance!</p>
            <a href="/pages/static/contact.php" class="btn-primary">Contact Support</a>
        </div>
    </div>
</div>

<style>
.size-guide-page {
    background: #fff;
    padding: 60px 0;
}

.size-header {
    text-align: center;
    margin-bottom: 50px;
}

.size-header h1 {
    font-size: 42px;
    color: #1e293b;
    margin-bottom: 15px;
}

.size-header p {
    font-size: 18px;
    color: #64748b;
}

/* Size Tool */
.size-tool {
    background: linear-gradient(135deg, #eff6ff 0%, #ffffff 100%);
    padding: 40px;
    border-radius: 20px;
    margin-bottom: 50px;
}

.size-tool h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #1e293b;
}

.size-calculator {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    justify-content: center;
}

.calculator-form {
    flex: 1;
    min-width: 250px;
}

.calculator-form .form-group {
    margin-bottom: 20px;
}

.calculator-form label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
}

.calculator-form input,
.calculator-form select {
    width: 100%;
    padding: 12px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
}

.btn-calculate {
    background: #3b82f6;
    color: white;
    padding: 12px 30px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    width: 100%;
}

.calculator-result {
    flex: 1;
    text-align: center;
    padding: 20px;
    background: white;
    border-radius: 12px;
}

.result-size {
    font-size: 48px;
    font-weight: bold;
    color: #3b82f6;
    margin: 15px 0;
}

/* Size Charts */
.size-charts {
    margin-bottom: 50px;
}

.size-chart {
    margin-bottom: 40px;
}

.size-chart h2 {
    font-size: 24px;
    margin-bottom: 20px;
    color: #1e293b;
}

.size-table {
    width: 100%;
    border-collapse: collapse;
    background: #f8fafc;
    border-radius: 12px;
    overflow: hidden;
}

.size-table th,
.size-table td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #e2e8f0;
}

.size-table th {
    background: #e2e8f0;
    font-weight: 600;
}

/* Measure Guide */
.measure-guide {
    background: #f8fafc;
    padding: 40px;
    border-radius: 20px;
    margin-bottom: 50px;
}

.measure-guide h2 {
    text-align: center;
    margin-bottom: 30px;
}

.measure-steps {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

.step {
    text-align: center;
}

.step-number {
    width: 50px;
    height: 50px;
    background: #3b82f6;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    font-weight: bold;
    margin: 0 auto 15px;
}

/* Fit Tips */
.fit-tips {
    margin-bottom: 50px;
}

.fit-tips h2 {
    text-align: center;
    margin-bottom: 30px;
}

.tips-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

.tip {
    text-align: center;
    padding: 25px;
    background: #f8fafc;
    border-radius: 12px;
}

.tip i {
    font-size: 36px;
    color: #3b82f6;
    margin-bottom: 15px;
}

/* Brand Notes */
.brand-notes {
    margin-bottom: 50px;
}

.brand-notes h2 {
    text-align: center;
    margin-bottom: 30px;
}

.brand-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
}

.brand-note {
    background: #f8fafc;
    padding: 15px;
    border-radius: 8px;
    border-left: 3px solid #3b82f6;
}

/* Size Help */
.size-help {
    text-align: center;
    background: #eff6ff;
    padding: 40px;
    border-radius: 16px;
}

.size-help h3 {
    font-size: 24px;
    margin-bottom: 15px;
}

.size-help p {
    margin-bottom: 20px;
    color: #64748b;
}

/* Responsive */
@media (max-width: 1024px) {
    .measure-steps,
    .tips-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .brand-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .size-header h1 {
        font-size: 32px;
    }
    .measure-steps,
    .tips-grid,
    .brand-grid {
        grid-template-columns: 1fr;
    }
    .size-table {
        display: block;
        overflow-x: auto;
    }
}
</style>

<script>
function calculateSize() {
    let footLength = parseFloat(document.getElementById('footLength').value);
    const category = document.getElementById('sizeCategory').value;
    
    if (isNaN(footLength) || footLength <= 0) {
        alert('Please enter a valid foot length in cm');
        return;
    }
    
    let size = '';
    let note = '';
    
    if (category === 'men') {
        if (footLength >= 29.3) size = '12+ (US)';
        else if (footLength >= 28.4) size = '11 (US)';
        else if (footLength >= 28.0) size = '10.5 (US)';
        else if (footLength >= 27.6) size = '10 (US)';
        else if (footLength >= 27.1) size = '9.5 (US)';
        else if (footLength >= 26.7) size = '9 (US)';
        else if (footLength >= 26.3) size = '8.5 (US)';
        else if (footLength >= 25.9) size = '8 (US)';
        else if (footLength >= 25.4) size = '7.5 (US)';
        else if (footLength >= 25.0) size = '7 (US)';
        else size = '6 or smaller (US)';
        note = 'Men\'s sizes are based on US standard.';
    } else if (category === 'women') {
        if (footLength >= 26.7) size = '11+ (US)';
        else if (footLength >= 26.2) size = '10.5 (US)';
        else if (footLength >= 25.8) size = '10 (US)';
        else if (footLength >= 25.4) size = '9.5 (US)';
        else if (footLength >= 25.0) size = '9 (US)';
        else if (footLength >= 24.6) size = '8.5 (US)';
        else if (footLength >= 24.1) size = '8 (US)';
        else if (footLength >= 23.7) size = '7.5 (US)';
        else if (footLength >= 23.3) size = '7 (US)';
        else size = '6.5 or smaller (US)';
        note = 'Women\'s sizes are based on US standard.';
    } else {
        if (footLength >= 21.0) size = '4Y (US)';
        else if (footLength >= 20.3) size = '3Y (US)';
        else if (footLength >= 19.7) size = '2Y (US)';
        else if (footLength >= 19.1) size = '1Y (US)';
        else if (footLength >= 18.4) size = '13C (US)';
        else if (footLength >= 17.8) size = '12C (US)';
        else if (footLength >= 17.1) size = '11C (US)';
        else size = '10C or smaller (US)';
        note = 'Kids\' sizes vary by age. Check the chart for more details.';
    }
    
    document.getElementById('resultSize').textContent = size;
    document.getElementById('sizeNote').textContent = note;
    document.getElementById('sizeResult').style.display = 'block';
}
</script>

<?php include '../../includes/footer.php'; ?>