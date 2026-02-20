import ApexCharts from "apexcharts";

// ===== Graphique pour le Tableau de Bord
const renderDashboardChart = () => {
  const chartEl = document.querySelector("#dashboardChart");

  // Vérifie si l'élément existe avant de créer le graphique
  if (chartEl) {
    const options = {
      series: [
        {
          name: "Ventes",
          data: [23, 11, 22, 27, 13, 22, 37, 21, 44, 22, 30, 45], // Données statiques pour l'exemple
        },
      ],
      chart: {
        type: "bar",
        height: 350,
        toolbar: {
          show: false,
        },
        foreColor: '#667085', // color-gray-500
      },
      colors: ["#3641f5"], // color-brand-600
      plotOptions: {
        bar: {
          horizontal: false,
          columnWidth: "55%",
          borderRadius: 4,
        },
      },
      dataLabels: {
        enabled: false,
      },
      stroke: {
        show: true,
        width: 2,
        colors: ["transparent"],
      },
      xaxis: {
        categories: ["Jan", "Fev", "Mar", "Avr", "Mai", "Juin", "Juil", "Aou", "Sep", "Oct", "Nov", "Dec"],
      },
      yaxis: {
        title: {
          text: "€ (milliers)",
        },
      },
      fill: {
        opacity: 1,
      },
      tooltip: {
        y: {
          formatter: function (val) {
            return "€ " + val + " milliers";
          },
        },
        theme: 'dark'
      },
      grid: {
        borderColor: '#e4e7ec' // color-gray-200
      }
    };

    const chart = new ApexCharts(chartEl, options);
    chart.render();
  }
};

export default renderDashboardChart;