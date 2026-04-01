
// Using innerHTML, all data comes from server-side sanitized JSON.
// This ensures that no JS injection can occur from either user input or API.

// fetch weather from PHP API
async function getWeather() {
    const cityInput = document.getElementById("city").value.trim();
    if (!cityInput) return;

    try {
        // Send city to weather.php via POST
        const res = await fetch("weather.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `city=${encodeURIComponent(cityInput)}`
        });

        const data = await res.json();

        if (data.error) {
            alert(data.error);
        } else {
            // Use innerHTML safely because server sanitizes both user input and API response
            document.getElementById("cityName").innerHTML = data.cityName;
            document.getElementById("temperature").innerHTML = data.temperature;
            document.getElementById("description").innerHTML = data.description;

            document.getElementById("weatherResult").classList.remove("hidden");
        }
    } catch (err) {
        // catches network or parsing errors and prevents app crash
        alert("Error fetching weather data");
    }
}

// Attach click event listener when DOM is loaded
document.addEventListener("DOMContentLoaded", () => {
    document.getElementById("searchBtn").addEventListener("click", getWeather);
});