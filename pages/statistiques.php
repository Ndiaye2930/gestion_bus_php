<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background: #121212;
            color: white;
            text-align: center;
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 900px;
            margin: auto;
            padding: 20px;
        }
        canvas {
            background: #1e1e1e;
            padding: 10px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(255, 255, 255, 0.2);
            margin-bottom: 30px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>📊 Tickets vendus par mois</h2>
    <canvas id="ticketsMoisChart"></canvas>

    <h2>🥇 Top 5 des bus les plus rentables</h2>
    <canvas id="topBusChart"></canvas>

    <h2>🚌 Bus disponibles par ligne</h2>
    <canvas id="busParLigneChart"></canvas>

    <h2>🎟 Tickets vendus par trajet</h2>
    <canvas id="ticketsParTrajetChart"></canvas>

    <h2>💰 Revenus des tickets par bus et ligne</h2>
    <canvas id="revenusBusLigneChart"></canvas>
</div>

<script>
fetch('/Gestion_bus_php/pages/stats_data.php')
    .then(response => response.json())
    .then(data => {
        const options = {
            plugins: {
                legend: { labels: { color: "white" } },
                tooltip: { enabled: true },
            },
            scales: {
                x: { ticks: { color: "white" }, grid: { color: "#555" } },
                y: { ticks: { color: "white" }, grid: { color: "#555" } }
            }
        };

        // 📊 Tickets vendus par mois (Bar Chart)
        new Chart(document.getElementById("ticketsMoisChart"), {
            type: 'bar',
            data: {
                labels: ["Jan", "Fév", "Mar", "Avr", "Mai", "Juin", "Juil", "Août", "Sep", "Oct", "Nov", "Déc"],
                datasets: [{
                    label: "Tickets vendus",
                    backgroundColor: "rgba(0, 123, 255, 0.7)",
                    borderColor: "#007bff",
                    borderWidth: 2,
                    data: data.tickets_par_mois.map(d => d.total || 0)
                }]
            },
            options
        });

        // 🥇 Top 5 des bus les plus rentables (Pie Chart)
        new Chart(document.getElementById("topBusChart"), {
            type: 'pie',
            data: {
                labels: data.top_bus.map(d => d.immatriculation),
                datasets: [{
                    label: "Revenu généré",
                    backgroundColor: ["rgba(255, 99, 132, 0.7)", "rgba(54, 162, 235, 0.7)", "rgba(255, 206, 86, 0.7)", "rgba(75, 192, 192, 0.7)", "rgba(153, 102, 255, 0.7)"],
                    borderColor: "white",
                    borderWidth: 1,
                    data: data.top_bus.map(d => d.revenue)
                }]
            },
            options
        });

        // 🚌 Bus par ligne (Bar Chart)
        new Chart(document.getElementById("busParLigneChart"), {
            type: 'bar',
            data: {
                labels: data.bus_par_ligne.map(d => d.nom),
                datasets: [{
                    label: "Nombre de bus",
                    backgroundColor: "rgba(255, 165, 0, 0.7)",
                    borderColor: "#ffa500",
                    borderWidth: 2,
                    data: data.bus_par_ligne.map(d => d.total)
                }]
            },
            options
        });

        // 🎟 Nombre de tickets vendus par trajet (Bar Chart)
        new Chart(document.getElementById("ticketsParTrajetChart"), {
            type: 'bar',
            data: {
                labels: data.tickets_par_trajet.map(d => "Trajet " + d.id),
                datasets: [{
                    label: "Tickets vendus",
                    backgroundColor: "rgba(128, 0, 128, 0.7)",
                    borderColor: "#800080",
                    borderWidth: 2,
                    data: data.tickets_par_trajet.map(d => d.nombre_tickets_vendus)
                }]
            },
            options
        });

        // 💰 Montant total des tickets vendus par bus et par ligne (Bar Chart)
        new Chart(document.getElementById("revenusBusLigneChart"), {
            type: 'bar',
            data: {
                labels: data.revenus_bus_ligne.map(d => d.ligne + " - " + d.bus),
                datasets: [{
                    label: "Montant total",
                    backgroundColor: "rgba(255, 69, 0, 0.7)",
                    borderColor: "#ff4500",
                    borderWidth: 2,
                    data: data.revenus_bus_ligne.map(d => d.montant)
                }]
            },
            options
        });
    });
</script>

</body>
</html>
