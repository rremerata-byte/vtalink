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
            <div class="dimension-box" data-dimension="material-type" style="cursor: pointer;">
                <span class="dimension-text">Material Type</span>
                <span class="plus-icon">+</span>
            </div>
            <div class="dimension-box" data-dimension="common-sizes" style="cursor: pointer;">
                <span class="dimension-text">Common Sizes</span>
                <span class="plus-icon">+</span>
            </div>
            <div class="dimension-box" data-dimension="common-stickers" style="cursor: pointer;">
                <span class="dimension-text">Common Sticker</span>
                <span class="plus-icon">+</span>
            </div>
            <div class="dimension-box" data-dimension="sticker-used" style="cursor: pointer;">
                <span class="dimension-text">Sticker Used</span>
                <span class="plus-icon">+</span>
            </div>
        </div>

        <div class="continue-section" id="continueSection" style="display: none;">
            <a href="{{ route('order.form', ['service_id' => $serviceId ?? 4]) }}" class="continue-button">Continue to Order</a>
        </div>

        <div class="contact-section">
            <p class="contact-question">Looking for something else?</p>
            <a href="{{ route('contact') }}" class="contact-link">Contact Us</a>
        </div>

        <a href="javascript:history.back()" class="back-link">&lt; Back</a>
    </main>

    <script>
        let orderData = JSON.parse(sessionStorage.getItem('orderData') || '{}');
        if (!orderData.serviceType) { orderData.serviceType = 'Stickers'; sessionStorage.setItem('orderData', JSON.stringify(orderData)); }
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.dimension-box').forEach(box => {
                box.addEventListener('click', function() {
                    const d = this.getAttribute('data-dimension');
                    if (d === 'material-type') showMaterialTypeOptions();
                    else if (d === 'common-sizes') showCommonSizesOptions();
                    else if (d === 'common-stickers') showCommonStickersOptions();
                    else if (d === 'sticker-used') showStickerUsedOptions();
                });
            });
            loadSelections();
            animatePageLoad();
        });

        function createModal(id, title, options, field) {
            const modal = document.createElement('div');
            modal.id = id;
            modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 1000; animation: fadeIn 0.3s ease;';
            const modalContent = document.createElement('div');
            modalContent.style.cssText = 'background: white; padding: 30px; border-radius: 15px; max-width: 500px; width: 90%; box-shadow: 0 8px 32px rgba(0,0,0,0.3); animation: slideUp 0.3s ease;';
            modalContent.innerHTML = `<h2 style="margin-bottom: 20px; color: #333; font-size: 24px; font-weight: bold;">${title}</h2>
                <div style="display: flex; flex-direction: column; gap: 15px;">${options.map(opt => 
                `<button class="option-btn" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">${opt}</button>`).join('')}
                </div><div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button type="button" onclick="closeModal('${id}')" class="btn-cancel" style="padding: 12px 24px; background: #f5f5f5; border: 1px solid #ddd; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 500; color: #333; transition: all 0.3s ease;">Cancel</button></div>`;
            modal.appendChild(modalContent);
            document.body.appendChild(modal);
            const style = document.createElement('style');
            style.textContent = '@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } } @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }';
            document.head.appendChild(style);
            modalContent.querySelectorAll('.option-btn').forEach(btn => {
                btn.addEventListener('mouseenter', function() { this.style.background = '#f5f5f5'; this.style.borderColor = '#E94E9F'; });
                btn.addEventListener('mouseleave', function() { this.style.background = 'white'; this.style.borderColor = '#ddd'; });
                btn.addEventListener('click', function() {
                    orderData[field] = this.textContent;
                    sessionStorage.setItem('orderData', JSON.stringify(orderData));
                    updateDimensionBox(id.replace('Modal',''), this.textContent);
                    checkAndShowContinue();
                    closeModal(id);
                });
            });
            modal.addEventListener('click', function(e) { if (e.target === modal) closeModal(id); });
        }

        function showMaterialTypeOptions() {
            createModal('material-typeModal', 'Material Type', ['Paper Sticker', 'Vinyl Sticker', 'Transparent (Clear) Sticker', 'Matte Sticker', 'Glossy Sticker'], 'materialType');
        }

        function showCommonSizesOptions() {
            createModal('common-sizesModal', 'Common Sizes', ['4 × 6 in', '5 × 7 in', '6 × 8 in', '7 × 9 in'], 'commonSizes');
        }

        function showCommonStickersOptions() {
            createModal('common-stickersModal', 'Common Sticker', ['Square', 'Rectangle', 'Circle', 'Oval', 'Custom / Die-cut (your own shape or logo)'], 'commonStickers');
        }

        function showStickerUsedOptions() {
            createModal('sticker-usedModal', 'Sticker Used', ['Branding & Marketing', 'Packaging', 'Decorative', 'Informational', 'Promotional'], 'stickerUsed');
        }

        function closeModal(id) { const modal = document.getElementById(id); if (modal) modal.remove(); }
        function updateDimensionBox(dimension, value) {
            const box = document.querySelector(`[data-dimension="${dimension}"]`);
            if (box) { box.querySelector('.dimension-text').textContent = value; box.style.background = '#f0f8ff'; box.style.borderColor = '#E94E9F'; }
        }
        function loadSelections() {
            if (orderData.materialType) updateDimensionBox('material-type', orderData.materialType);
            if (orderData.commonSizes) updateDimensionBox('common-sizes', orderData.commonSizes);
            if (orderData.commonStickers) updateDimensionBox('common-stickers', orderData.commonStickers);
            if (orderData.stickerUsed) updateDimensionBox('sticker-used', orderData.stickerUsed);
            checkAndShowContinue();
        }
        function checkAndShowContinue() {
            const continueSection = document.getElementById('continueSection');
            if (orderData.materialType || orderData.commonSizes || orderData.commonStickers || orderData.stickerUsed) continueSection.style.display = 'block';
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
