const ctx = document.getElementById("savingChart");

if (ctx) {
    new Chart(ctx, {
        type: "line",

        data: {
            labels: ["Sen", "Sel", "Rab", "Kam", "Jum", "Sab", "Min"],

            datasets: [
                {
                    label: "Tabungan",

                    data: [2000, 5000, 3000, 7000, 4000, 6000, 8000],

                    borderColor: "#1E88E5",

                    backgroundColor: "rgba(30,136,229,0.1)",

                    tension: 0.4,

                    fill: true,
                },
            ],
        },
    });
}
