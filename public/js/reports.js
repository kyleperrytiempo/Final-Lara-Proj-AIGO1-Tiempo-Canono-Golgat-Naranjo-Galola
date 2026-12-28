
document.addEventListener("DOMContentLoaded", () => {

    // GET HTML ELEMENTS

    const reportType = document.getElementById("reportType");
    const eventDate = document.getElementById("eventDate");
    const attendanceStatus = document.getElementById("attendanceStatus");

    const attendanceStatusGroup =
        document.getElementById("attendanceStatusGroup");

    const applyFilters = document.getElementById("applyFilters");
    const resetFilters = document.getElementById("resetFilters");
    const printReport = document.getElementById("printReport");

    const reportTitle = document.getElementById("reportTitle");
    const selectedDateLabel = document.getElementById("selectedDateLabel");
    const generatedAt = document.getElementById("generatedAt");
    const noResults = document.getElementById("noResults");

    const totalRecords = document.getElementById("totalRecords");
    const totalCaption = document.getElementById("totalCaption");

    const summarySecond = document.getElementById("summarySecond");
    const summarySecondCaption =
        document.getElementById("summarySecondCaption");

    const summaryThird = document.getElementById("summaryThird");
    const summaryThirdCaption =
        document.getElementById("summaryThirdCaption");

    const sections = document.querySelectorAll(
        "[data-report-section]"
    );


    // REPORT TITLES

    const titles = {
        events: "Events Report",
        attendance: "Attendance Report",
        evaluations: "Evaluation Report"
    };


    // FORMAT DATE

    function formatDate(dateString) {

        if (!dateString) {
            return "All Event Dates";
        }

        const parts = dateString.split("-").map(Number);

        const date = new Date(
            parts[0],
            parts[1] - 1,
            parts[2]
        );

        return date.toLocaleDateString("en-PH", {
            year: "numeric",
            month: "long",
            day: "numeric"
        });
    }


    // FORMAT CURRENCY

    function formatCurrency(amount) {

        return Number(amount).toLocaleString("en-PH", {
            style: "currency",
            currency: "PHP"
        });
    }


    // UPDATE SUMMARY CARDS

    function updateSummary(type, visibleRows) {

        totalRecords.textContent = visibleRows.length;


        // EVENTS REPORT SUMMARY

        if (type === "events") {

            totalCaption.textContent = "Total Events";

            const locations = new Set(
                visibleRows.map(row =>
                    row.cells[3]?.textContent.trim()
                ).filter(Boolean)
            );

            summarySecond.textContent = locations.size;
            summarySecondCaption.textContent = "Locations";

            const totalFunds = visibleRows.reduce(
                (total, row) => {
                    return total +
                        Number(row.dataset.funds || 0);
                },
                0
            );

            summaryThird.textContent =
                formatCurrency(totalFunds);

            summaryThirdCaption.textContent = "Total Funds";

            return;
        }


        // ATTENDANCE REPORT SUMMARY

        if (type === "attendance") {

            totalCaption.textContent = "Attendance Records";

            const presentCount = visibleRows.filter(row =>
                row.dataset.attendanceStatus?.toLowerCase() === "present"
            ).length;

            const absentCount = visibleRows.filter(row =>
                row.dataset.attendanceStatus?.toLowerCase() === "absent"
            ).length;

            summarySecond.textContent = presentCount;
            summarySecondCaption.textContent = "Present";

            summaryThird.textContent = absentCount;
            summaryThirdCaption.textContent = "Absent";

            return;
        }


        // EVALUATION REPORT SUMMARY

        totalCaption.textContent = "Evaluations";

        const ratings = visibleRows
            .map(row => row.cells[4]?.textContent.trim())
            .filter(value => value !== "")
            .map(Number)
            .filter(Number.isFinite);

        const averageRating = ratings.length > 0
            ? (
                ratings.reduce((sum, rating) => sum + rating, 0)
                / ratings.length
            ).toFixed(2)
            : "—";

        summarySecond.textContent = averageRating;
        summarySecondCaption.textContent = "Average Rating";

        summaryThird.textContent = ratings.length;
        summaryThirdCaption.textContent = "Ratings Submitted";
    }


    // GENERATE REPORT

    function generateReport() {

        const type = reportType.value;
        const selectedEventDate = eventDate.value;
        const selectedStatus = attendanceStatus.value;

        // UPDATE REPORT INFORMATION

        reportTitle.textContent = titles[type];

        selectedDateLabel.textContent =
            formatDate(selectedEventDate);

        generatedAt.textContent =
            new Date().toLocaleString("en-PH");


        // SHOW STATUS FILTER ONLY FOR ATTENDANCE

        attendanceStatusGroup.hidden =
            type !== "attendance";


        let visibleRows = [];


        // LOOP THROUGH REPORT SECTIONS

        sections.forEach(section => {

            const sectionType = section.dataset.reportSection;

            const isCurrentSection = sectionType === type;

            // Show only the selected report
            section.hidden = !isCurrentSection;

            if (!isCurrentSection) {
                return;
            }


            const rows = Array.from(
                section.querySelectorAll("tbody tr")
            ).filter(row =>
                !row.classList.contains("empty-row")
            );


            // FILTER RECORDS

            rows.forEach(row => {

                // Filter using the EVENT date
                const rowEventDate =
                    row.dataset.eventDate || "";

                const matchesDate =
                    !selectedEventDate ||
                    rowEventDate === selectedEventDate;


                // Attendance status filter
                const rowStatus =
                    row.dataset.attendanceStatus || "";

                const matchesStatus =
                    type !== "attendance" ||
                    selectedStatus === "all" ||
                    rowStatus === selectedStatus;


                const shouldShow =
                    matchesDate && matchesStatus;

                row.hidden = !shouldShow;

                if (shouldShow) {
                    visibleRows.push(row);
                }

            });


            // EMPTY DATABASE MESSAGE INSIDE TABLE

            const emptyRow = section.querySelector(".empty-row");

            if (emptyRow) {
                emptyRow.hidden = visibleRows.length > 0;
            }

        });


        // NO RESULTS MESSAGE

        noResults.hidden = visibleRows.length > 0;


        // UPDATE SUMMARY

        updateSummary(type, visibleRows);
    }


    // GENERATE REPORT BUTTON

    applyFilters.addEventListener("click", () => {
        generateReport();
    });


    // CHANGE REPORT TYPE

    reportType.addEventListener("change", () => {
        generateReport();
    });


    // RESET FILTERS

    resetFilters.addEventListener("click", () => {

        eventDate.value = "";
        reportType.value = "events";
        attendanceStatus.value = "all";

        generateReport();
    });


    // PRINT REPORT

    printReport.addEventListener("click", () => {

        generateReport();
        window.print();

    });


    // INITIAL REPORT

    generateReport();

});

