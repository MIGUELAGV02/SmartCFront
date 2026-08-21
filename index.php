<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartCredit - Calculadora de Préstamos Multidivisa</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="app-container">
        <!-- Header -->
        <header class="app-header">
            <div class="logo-area">
                <span class="logo-icon">💳</span>
                <h1>SmartCredit</h1>
            </div>
            <p class="subtitle">Calcula tus cuotas mensuales y visualízalas en Pesos, Dólares y Euros en tiempo real.</p>
        </header>

        <!-- Main Content -->
        <main class="calculator-grid">
            <!-- Formulario de Entrada -->
            <section class="card form-card">
                <h2>Datos del Préstamo</h2>
                <form id="loan-form">
                    <!-- Monto y Moneda -->
                    <div class="form-group">
                        <label for="amount">Monto del Préstamo</label>
                        <div class="input-with-select">
                            <input 
                                type="number" 
                                id="amount" 
                                name="amount" 
                                placeholder="Ej. 50000" 
                                min="1" 
                                step="any" 
                                required
                            >
                            <select id="currency" name="currency">
                                <option value="MXN" selected>MXN (🇲🇽)</option>
                                <option value="USD">USD (🇺🇸)</option>
                                <option value="EUR">EUR (🇪🇺)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Tasa de Interés -->
                    <div class="form-group">
                        <label for="interest-rate">Tasa de Interés Anual (%)</label>
                        <input 
                            type="number" 
                            id="interest-rate" 
                            name="interest-rate" 
                            placeholder="Ej. 12.5" 
                            min="0" 
                            step="0.01" 
                            required
                        >
                    </div>

                    <!-- Plazo en Meses -->
                    <div class="form-group">
                        <label for="term-months">Plazo (Meses)</label>
                        <input 
                            type="number" 
                            id="term-months" 
                            name="term-months" 
                            placeholder="Ej. 12" 
                            min="1" 
                            max="360" 
                            required
                        >
                        <!-- Accesos rápidos de meses -->
                        <div class="quick-terms">
                            <button type="button" class="btn-chip" data-months="6">6m</button>
                            <button type="button" class="btn-chip" data-months="12">12m</button>
                            <button type="button" class="btn-chip" data-months="24">24m</button>
                            <button type="button" class="btn-chip" data-months="36">36m</button>
                            <button type="button" class="btn-chip" data-months="48">48m</button>
                        </div>
                    </div>

                    <!-- Botón de Envío -->
                    <button type="submit" id="btn-calculate" class="btn-primary">
                        <span class="btn-text">Calcular Pagos</span>
                        <span class="btn-loader" style="display: none;">Calculando...</span>
                    </button>
                </form>

                <!-- Mensaje de Error -->
                <div id="error-message" class="alert-box alert-danger" style="display: none;"></div>
            </section>

            <!-- Sección de Resultados -->
            <section class="card results-card" id="results-card">
                <!-- Estado Inicial / Placeholder -->
                <div id="placeholder-state" class="empty-state">
                    <div class="empty-icon">📊</div>
                    <h3>Esperando datos</h3>
                    <p>Completa el formulario y presiona "Calcular Pagos" para ver el desglose en MXN, USD y EUR.</p>
                </div>

                <!-- Contenedor de Resultados (Oculto por defecto) -->
                <div id="results-content" style="display: none;">
                    <div class="results-header">
                        <h2>Pago Mensual Estimado</h2>
                        <span class="badge-live">● Tipo de cambio en vivo</span>
                    </div>

                    <!-- Tarjetas de Cuotas por Divisa -->
                    <div class="currency-cards-grid">
                        <div class="currency-card mxn-card">
                            <div class="curr-header">
                                <span class="flag">🇲🇽</span>
                                <span class="curr-code">MXN (Pesos)</span>
                            </div>
                            <div class="curr-amount" id="res-monthly-mxn">$0.00</div>
                            <span class="curr-subtext">por mes</span>
                        </div>

                        <div class="currency-card usd-card">
                            <div class="curr-header">
                                <span class="flag">🇺🇸</span>
                                <span class="curr-code">USD (Dólares)</span>
                            </div>
                            <div class="curr-amount" id="res-monthly-usd">$0.00</div>
                            <span class="curr-subtext">por mes</span>
                        </div>

                        <div class="currency-card eur-card">
                            <div class="curr-header">
                                <span class="flag">🇪🇺</span>
                                <span class="curr-code">EUR (Euros)</span>
                            </div>
                            <div class="curr-amount" id="res-monthly-eur">€0.00</div>
                            <span class="curr-subtext">por mes</span>
                        </div>
                    </div>

                    <!-- Detalle del Préstamo -->
                    <div class="breakdown-section">
                        <h3>Detalle Financiero</h3>
                        <div class="breakdown-table-wrapper">
                            <table class="breakdown-table">
                                <thead>
                                    <tr>
                                        <th>Concepto</th>
                                        <th>🇲🇽 MXN</th>
                                        <th>🇺🇸 USD</th>
                                        <th>🇪🇺 EUR</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Monto Prestado</td>
                                        <td id="res-amount-mxn">-</td>
                                        <td id="res-amount-usd">-</td>
                                        <td id="res-amount-eur">-</td>
                                    </tr>
                                    <tr>
                                        <td>Total Intereses</td>
                                        <td id="res-interest-mxn" class="text-warning">-</td>
                                        <td id="res-interest-usd" class="text-warning">-</td>
                                        <td id="res-interest-eur" class="text-warning">-</td>
                                    </tr>
                                    <tr class="row-highlight">
                                        <td><strong>Total a Pagar</strong></td>
                                        <td id="res-total-mxn"><strong>-</strong></td>
                                        <td id="res-total-usd"><strong>-</strong></td>
                                        <td id="res-total-eur"><strong>-</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Barra informativa de Tipo de Cambio -->
                    <div class="rates-footer" id="rates-info">
                        <span>Tipos de cambio: 1 USD = <span id="rate-mxn">-</span> MXN | 1 USD = <span id="rate-eur">-</span> EUR</span>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script src="scripts.js"></script>
</body>
</html>
