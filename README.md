# SmartCredit - Frontend

Interfaz web para la calculadora de préstamos multidivisa **SmartCredit**. Permite a los usuarios calcular cuotas de préstamos amortizados y visualizar los resultados convertidos simultáneamente en Pesos Mexicanos (MXN), Dólares Estadounidenses (USD) y Euros (EUR).

---

## 🚀 Características

- **Cálculo de Préstamos:** Ingreso de monto, moneda base (MXN, USD, EUR), tasa de interés anual (%) y plazo en meses.
- **Botones Rápidos de Plazo:** Accesos directos para seleccionar plazos comunes (6, 12, 24, 36 y 48 meses).
- **Visualización Multidivisa en Tiempo Real:** Visualización simultánea de cuotas mensuales y desglose de montos en MXN, USD y EUR utilizando tasas de cambio en vivo.
- **Diseño Moderno y Responsivo:** Interfaz adaptable a dispositivos móviles y de escritorio.

---

## 🛠️ Tecnologías

- **HTML5 / PHP** (Estructura de la interfaz)
- **CSS3** (Estilos y diseño responsivo)
- **JavaScript (ES6+)** (Lógica de interacción y consumo asíncrono de la API mediante `fetch`)

---

## ⚙️ Requisitos Previos

1. Servidor local con soporte PHP (por ejemplo, el servidor integrado de PHP, XAMPP, Laragon, WampServer).
2. Backend de la API de SmartCredit (Flask) ejecutándose en `http://127.0.0.1:5000`.

---

## 💻 Instrucciones de Uso

### 1. Iniciar con el servidor integrado de PHP
Desde la terminal en la raíz del proyecto frontend, ejecuta:
```bash
php -S localhost:8000
```

### 2. Abrir en el navegador
Ingresa en tu navegador web:
```text
http://localhost:8000
```

---

## 🔌 Conexión con el Backend

El frontend se comunica de manera predeterminada con la API desplegada en Render:
- **URL Base:** `https://smartcback.onrender.com`
- **POST** `https://smartcback.onrender.com/api/calculate`
- **GET** `https://smartcback.onrender.com/api/rates`

**Estructura del cuerpo de la petición (JSON):**
```json
{
  "amount": 50000,
  "currency": "MXN",
  "interest_rate": 12.5,
  "term_months": 12
}
```
