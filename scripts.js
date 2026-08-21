const API_URL = "http://127.0.0.1:5000/api/calculate";

document.addEventListener("DOMContentLoaded", () => {
    const loanForm = document.getElementById("loan-form");
    const amountInput = document.getElementById("amount");
    const currencySelect = document.getElementById("currency");
    const interestInput = document.getElementById("interest-rate");
    const termInput = document.getElementById("term-months");
    const btnCalculate = document.getElementById("btn-calculate");
    const btnText = btnCalculate.querySelector(".btn-text");
    const btnLoader = btnCalculate.querySelector(".btn-loader");
    const errorMessage = document.getElementById("error-message");
    
    const placeholderState = document.getElementById("placeholder-state");
    const resultsContent = document.getElementById("results-content");

    const termChips = document.querySelectorAll(".btn-chip");
    termChips.forEach(chip => {
        chip.addEventListener("click", () => {
            termInput.value = chip.getAttribute("data-months");
            termInput.focus();
        });
    });

    const formatMXN = (val) => new Intl.NumberFormat("es-MX", { style: "currency", currency: "MXN" }).format(val);
    const formatUSD = (val) => new Intl.NumberFormat("en-US", { style: "currency", currency: "USD" }).format(val);
    const formatEUR = (val) => new Intl.NumberFormat("de-DE", { style: "currency", currency: "EUR" }).format(val);

    loanForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        hideError();

        const amount = parseFloat(amountInput.value);
        const currency = currencySelect.value;
        const interestRate = parseFloat(interestInput.value);
        const termMonths = parseInt(termInput.value, 10);

        if (isNaN(amount) || amount <= 0) {
            showError("Por favor, ingresa un monto válido mayor a 0.");
            return;
        }

        if (isNaN(interestRate) || interestRate < 0) {
            showError("Por favor, ingresa una tasa de interés válida (0 o superior).");
            return;
        }

        if (isNaN(termMonths) || termMonths <= 0) {
            showError("Por favor, ingresa un plazo en meses mayor a 0.");
            return;
        }

        setLoading(true);

        try {
            const response = await fetch(API_URL, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    amount: amount,
                    currency: currency,
                    interest_rate: interestRate,
                    term_months: termMonths
                })
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.error || "Ocurrió un error al procesar el cálculo.");
            }

            renderResults(result.data);

        } catch (err) {
            console.error("Error al conectar con la API:", err);
            showError(
                err.message.includes("Failed to fetch") || err.message.includes("NetworkError")
                    ? "No se pudo conectar con el servidor backend (Flask). Asegúrate de que esté corriendo en http://127.0.0.1:5000"
                    : err.message
            );
        } finally {
            setLoading(false);
        }
    });

    function renderResults(data) {
        document.getElementById("res-monthly-mxn").textContent = formatMXN(data.monthly_payment.MXN);
        document.getElementById("res-monthly-usd").textContent = formatUSD(data.monthly_payment.USD);
        document.getElementById("res-monthly-eur").textContent = formatEUR(data.monthly_payment.EUR);

        document.getElementById("res-amount-mxn").textContent = formatMXN(data.loan_amount.MXN);
        document.getElementById("res-amount-usd").textContent = formatUSD(data.loan_amount.USD);
        document.getElementById("res-amount-eur").textContent = formatEUR(data.loan_amount.EUR);

        document.getElementById("res-interest-mxn").textContent = formatMXN(data.total_interest.MXN);
        document.getElementById("res-interest-usd").textContent = formatUSD(data.total_interest.USD);
        document.getElementById("res-interest-eur").textContent = formatEUR(data.total_interest.EUR);

        document.getElementById("res-total-mxn").textContent = formatMXN(data.total_payment.MXN);
        document.getElementById("res-total-usd").textContent = formatUSD(data.total_payment.USD);
        document.getElementById("res-total-eur").textContent = formatEUR(data.total_payment.EUR);

        if (data.rates) {
            const rateMXN = data.rates.MXN ? data.rates.MXN.toFixed(4) : "-";
            const rateEUR = data.rates.EUR ? data.rates.EUR.toFixed(4) : "-";
            document.getElementById("rate-mxn").textContent = rateMXN;
            document.getElementById("rate-eur").textContent = rateEUR;
        }

        placeholderState.style.display = "none";
        resultsContent.style.display = "block";
    }

    function setLoading(isLoading) {
        btnCalculate.disabled = isLoading;
        btnText.style.display = isLoading ? "none" : "inline";
        btnLoader.style.display = isLoading ? "inline" : "none";
    }

    function showError(msg) {
        errorMessage.textContent = msg;
        errorMessage.style.display = "block";
    }

    function hideError() {
        errorMessage.textContent = "";
        errorMessage.style.display = "none";
    }
});
