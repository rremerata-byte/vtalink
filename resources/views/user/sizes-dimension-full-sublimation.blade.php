<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sizes & Dimension - VTA LINK PRINTING SERVICES</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #333333;
            overflow-x: hidden;
            min-height: 100vh;
        }

        .main-content {
            position: relative;
            min-height: 100vh;
            padding: 60px 40px 40px;
            background: linear-gradient(to bottom, #ff00ff 0%, #ff00ff 20%, #e0b0ff 40%, #b0e0ff 60%, #ffff00 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
        }

        .page-title {
            font-size: 32px;
            font-weight: bold;
            color: #333333;
            font-family: Arial, Helvetica, sans-serif;
            text-align: center;
            margin-bottom: 50px;
            margin-top: 40px;
        }

        .dimension-options {
            display: flex;
            flex-direction: column;
            gap: 20px;
            width: 100%;
            max-width: 400px;
            margin-bottom: 60px;
        }

        .dimension-box {
            background-color: #ffffff;
            border: 1px solid #333333;
            border-radius: 8px;
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .dimension-box:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
        }

        .dimension-text {
            font-size: 18px;
            font-weight: 500;
            color: #333333;
            font-family: Arial, Helvetica, sans-serif;
        }

        .plus-icon {
            width: 32px;
            height: 32px;
            border: 2px solid #333333;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 24px;
            font-weight: bold;
            color: #333333;
            line-height: 1;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .dimension-box:hover .plus-icon {
            background-color: #333333;
            color: #ffffff;
            transform: rotate(90deg);
        }

        .continue-section {
            display: flex;
            justify-content: center;
            margin: 30px 0;
        }

        .continue-button {
            background: #E94E9F;
            color: white;
            border: none;
            padding: 16px 40px;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(233, 78, 159, 0.3);
            text-decoration: none;
            display: inline-block;
        }

        .continue-button:hover {
            background: #d13d8a;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(233, 78, 159, 0.4);
        }

        .contact-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-bottom: 40px;
            gap: 5px;
        }

        .contact-question {
            font-size: 16px;
            font-weight: 500;
            color: #333333;
            font-family: Arial, Helvetica, sans-serif;
            text-align: center;
            margin: 0;
        }

        .contact-link {
            font-size: 16px;
            font-weight: 600;
            color: #E94E9F;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .contact-link:hover {
            color: #d13d8a;
            text-decoration: underline;
        }

        .back-link {
            font-size: 16px;
            font-weight: 500;
            color: #333333;
            text-decoration: none;
            margin-top: 20px;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            color: #E94E9F;
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 26px;
                margin-bottom: 40px;
            }

            .dimension-options {
                max-width: 100%;
            }

            .dimension-box {
                padding: 18px 20px;
            }

            .dimension-text {
                font-size: 16px;
            }

            .continue-button {
                padding: 14px 35px;
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <main class="main-content">
        <h1 class="page-title">Sizes & Dimension</h1>
        
        <div class="dimension-options">
            <div class="dimension-box" data-dimension="size" style="cursor: pointer;">
                <span class="dimension-text">Size</span>
                <span class="plus-icon">+</span>
            </div>
            <div class="dimension-box" data-dimension="print-coverage" style="cursor: pointer;">
                <span class="dimension-text">Print Coverage</span>
                <span class="plus-icon">+</span>
            </div>
        </div>

        <div class="continue-section" id="continueSection" style="display: none;">
            <a href="{{ route('order.form', ['service_id' => $serviceId ?? 1]) }}" class="continue-button">Continue to Order</a>
        </div>

        <div class="contact-section">
            <p class="contact-question">Looking for something else?</p>
            <a href="{{ route('contact') }}" class="contact-link">Contact Us</a>
        </div>

        <a href="javascript:history.back()" class="back-link">&lt; Back</a>
    </main>

    <script>
        let orderData = JSON.parse(sessionStorage.getItem('orderData') || '{}');
        if (!orderData.serviceType) { orderData.serviceType = 'Full Sublimation'; sessionStorage.setItem('orderData', JSON.stringify(orderData)); }
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.dimension-box').forEach(box => {
                box.addEventListener('click', function() {
                    const d = this.getAttribute('data-dimension');
                    if (d === 'size') showSizeOptions();
                    else if (d === 'print-coverage') showPrintCoverageOptions();
                });
            });
            loadSelections();
            animatePageLoad();
        });

        function showSizeOptions() {
            const modal = document.createElement('div');
            modal.id = 'sizeModal';
            modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 1000; animation: fadeIn 0.3s ease;';
            const modalContent = document.createElement('div');
            modalContent.style.cssText = 'background: white; padding: 30px; border-radius: 15px; max-width: 500px; width: 90%; box-shadow: 0 8px 32px rgba(0,0,0,0.3); animation: slideUp 0.3s ease;';
            const sizes = ['XS (Extra Small)', 'S (Small)', 'M (Medium)', 'L (Large)', 'XL (Extra Large)', 'XXL (2X Large)', 'Custom Size'];
            modalContent.innerHTML = `<h2 style="margin-bottom: 20px; color: #333; font-size: 24px; font-weight: bold;">Size</h2>
                <div style="display: flex; flex-direction: column; gap: 15px;">${sizes.map(s => 
                `<button class="size-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">${s}</button>`).join('')}
                </div><div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button type="button" onclick="closeSizeModal()" class="btn-cancel" style="padding: 12px 24px; background: #f5f5f5; border: 1px solid #ddd; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 500; color: #333; transition: all 0.3s ease;">Cancel</button></div>`;
            modal.appendChild(modalContent);
            document.body.appendChild(modal);
            const style = document.createElement('style');
            style.textContent = '@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } } @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }';
            document.head.appendChild(style);
            modalContent.querySelectorAll('.size-option').forEach(btn => {
                btn.addEventListener('mouseenter', function() { this.style.background = '#f5f5f5'; this.style.borderColor = '#E94E9F'; });
                btn.addEventListener('mouseleave', function() { this.style.background = 'white'; this.style.borderColor = '#ddd'; });
                btn.addEventListener('click', function() {
                    let selectedSize = this.textContent;
                    if (selectedSize === 'Custom Size') {
                        const size = prompt('Enter custom size:');
                        if (size) { selectedSize = `Custom: ${size}`; orderData.customSize = size; } else return;
                    }
                    orderData.size = selectedSize;
                    sessionStorage.setItem('orderData', JSON.stringify(orderData));
                    updateDimensionBox('size', selectedSize);
                    checkAndShowContinue();
                    closeSizeModal();
                });
            });
            modal.addEventListener('click', function(e) { if (e.target === modal) closeSizeModal(); });
        }

        function showPrintCoverageOptions() {
            const modal = document.createElement('div');
            modal.id = 'printCoverageModal';
            modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 1000; animation: fadeIn 0.3s ease;';
            const modalContent = document.createElement('div');
            modalContent.style.cssText = 'background: white; padding: 30px; border-radius: 15px; max-width: 500px; width: 90%; box-shadow: 0 8px 32px rgba(0,0,0,0.3); animation: slideUp 0.3s ease;';
            const coverage = ['Full Front', 'Full Back', 'Full Front & Back', 'Sleeves Only', 'Full Body (All Over)', 'Custom Coverage'];
            modalContent.innerHTML = `<h2 style="margin-bottom: 20px; color: #333; font-size: 24px; font-weight: bold;">Print Coverage</h2>
                <div style="display: flex; flex-direction: column; gap: 15px;">${coverage.map(c => 
                `<button class="coverage-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">${c}</button>`).join('')}
                </div><div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button type="button" onclick="closePrintCoverageModal()" class="btn-cancel" style="padding: 12px 24px; background: #f5f5f5; border: 1px solid #ddd; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 500; color: #333; transition: all 0.3s ease;">Cancel</button></div>`;
            modal.appendChild(modalContent);
            document.body.appendChild(modal);
            modalContent.querySelectorAll('.coverage-option').forEach(btn => {
                btn.addEventListener('mouseenter', function() { this.style.background = '#f5f5f5'; this.style.borderColor = '#E94E9F'; });
                btn.addEventListener('mouseleave', function() { this.style.background = 'white'; this.style.borderColor = '#ddd'; });
                btn.addEventListener('click', function() {
                    let selectedCoverage = this.textContent;
                    if (selectedCoverage === 'Custom Coverage') {
                        const coverage = prompt('Enter custom print coverage details:');
                        if (coverage) { selectedCoverage = `Custom: ${coverage}`; orderData.customCoverage = coverage; } else return;
                    }
                    orderData.printCoverage = selectedCoverage;
                    sessionStorage.setItem('orderData', JSON.stringify(orderData));
                    updateDimensionBox('print-coverage', selectedCoverage);
                    checkAndShowContinue();
                    closePrintCoverageModal();
                });
            });
            modal.addEventListener('click', function(e) { if (e.target === modal) closePrintCoverageModal(); });
        }

        function closeSizeModal() { const modal = document.getElementById('sizeModal'); if (modal) modal.remove(); }
        function closePrintCoverageModal() { const modal = document.getElementById('printCoverageModal'); if (modal) modal.remove(); }
        function updateDimensionBox(dimension, value) {
            const box = document.querySelector(`[data-dimension="${dimension}"]`);
            if (box) { box.querySelector('.dimension-text').textContent = value; box.style.background = '#f0f8ff'; box.style.borderColor = '#E94E9F'; }
        }
        function loadSelections() {
            if (orderData.size) updateDimensionBox('size', orderData.size);
            if (orderData.printCoverage) updateDimensionBox('print-coverage', orderData.printCoverage);
            checkAndShowContinue();
        }
        function checkAndShowContinue() {
            const continueSection = document.getElementById('continueSection');
            if (orderData.size && orderData.printCoverage) continueSection.style.display = 'block';
            else continueSection.style.display = 'none';
        }
        function animatePageLoad() {
            document.querySelectorAll('.dimension-box').forEach((box, index) => {
                box.style.opacity = '0'; box.style.transform = 'translateY(20px)'; box.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                setTimeout(() => { box.style.opacity = '1'; box.style.transform = 'translateY(0)'; }, index * 150);
            });
        }
    </script>
</body>
</html>
