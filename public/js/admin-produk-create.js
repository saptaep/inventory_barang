document.addEventListener("DOMContentLoaded", () => {
    const scanBtn = document.getElementById("scan-barcode-btn");
    const scanModal = document.getElementById("scan-modal");
    const closeScanModalBtn = document.getElementById("close-scan-modal");
    const barcodeInput = document.getElementById("barcode");

    let scanner;

    // Load QuaggaJS dynamically
    function loadQuagga(callback) {
        if (window.Quagga) {
            callback();
            return;
        }
        const script = document.createElement("script");
        script.src = "https://cdnjs.cloudflare.com/ajax/libs/quagga/0.12.1/quagga.min.js";
        script.onload = callback;
        document.head.appendChild(script);
    }

    function startScanner() {
        if (!window.Quagga) {
            console.error("QuaggaJS not loaded");
            return;
        }
        Quagga.init({
            inputStream: {
                name: "Live",
                type: "LiveStream",
                target: document.querySelector('#interactive'),
                constraints: {
                    facingMode: "environment" // Use rear camera
                },
            },
            decoder: {
                readers: ["code_128_reader", "ean_reader", "ean_8_reader", "code_39_reader", "upc_reader", "upc_e_reader", "codabar_reader"]
            },
            locate: true
        }, function (err) {
            if (err) {
                console.error(err);
                return;
            }
            Quagga.start();
        });

        Quagga.onDetected(onDetected);
    }

    function stopScanner() {
        if (window.Quagga) {
            Quagga.offDetected(onDetected);
            Quagga.stop();
        }
    }

    function onDetected(result) {
        if (result && result.codeResult && result.codeResult.code) {
            barcodeInput.value = result.codeResult.code;
            stopScanner();
            closeModal();
        }
    }

    function openModal() {
        scanModal.classList.remove("hidden");
        loadQuagga(startScanner);
    }

    function closeModal() {
        scanModal.classList.add("hidden");
        stopScanner();
    }

    scanBtn.addEventListener("click", openModal);
    closeScanModalBtn.addEventListener("click", closeModal);
});
