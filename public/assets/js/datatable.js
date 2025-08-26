function initializeDataTable(tableId) {
    $(tableId).DataTable({
        processing: false,
        searching: true,
        bDestroy: true,
        dom: "Bfrtip",
        paging: true,
        buttons: [
            {
                extend: "csv",
                exportOptions: {
                    columns: ":not(.no-export)",
                },
            },
            {
                extend: "excel",
                exportOptions: {
                    columns: ":not(.no-export)",
                },
            },
            {
                extend: "print",
                exportOptions: {
                    columns: ":not(.no-export)",
                },
            },
            {
                extend: "pdf",
                exportOptions: {
                    columns: ":not(.no-export)",
                },
            },
        ],
        initComplete: function (settings, json) {
            $(".table_card").removeClass("d-none");
            $(".table_spinner").addClass("d-none");
        },
    });
}

$(document).ready(function () {
    initializeDataTable("#category_table");
    initializeDataTable("#product_table");
    initializeDataTable("#coupon_table");
    initializeDataTable("#order_table");
    initializeDataTable("#invoice_table");
    
});
