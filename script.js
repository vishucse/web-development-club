$(document).ready(function () {
    $("#club-form").on("submit", function (event) {
        const phone = $("#phone").val();
        const selectedInterests = $("input[name='interests[]']:checked").length;

        if (!/^[0-9]{10}$/.test(phone)) {
            event.preventDefault();
            alert("Please enter a valid 10-digit phone number.");
            $("#phone").focus();
            return;
        }

        if (selectedInterests === 0) {
            event.preventDefault();
            alert("Please select at least one area of interest.");
            return;
        }

        if (!confirm("Are you sure you want to submit your club application?")) {
            event.preventDefault();
        }
    });

    $("#print").on("click", function () {
        window.print();
    });
});
