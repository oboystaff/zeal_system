$(document).ready(function () {

    $('.generate_report').on('click', function(event) {
        event.preventDefault();

        var from_date = $('input[name="from_date"]').val();
        var to_date = $('input[name="to_date"]').val();
        var status = $('select[name="status"]').val();

        $('#example4').DataTable().destroy();
        load_data(from_date, to_date, status);
    });

    function load_data(from_date = '', to_date = '', status = '') {
        var url = $("input[name='pickup-report_url']").attr("url");

        try {
            $('#example4').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: url,

                    data: {
                        from_date: from_date,
                        to_date: to_date,
                        status: status
                    }
                },

               columns: [

                    {data: 'DT_RowIndex', name: 'DT_RowIndex'},

                    {data: 'pickup_id', name: 'pickup_id'},

                    {data: 'customer_id', name: 'customer_id'},

                    {data: 'name', name: 'name'},

                    {data: 'site', name: 'site'},

                    {data: 'waste_received_kg', name: 'waste_received_kg'},

                    {data: 'waste_received_m3', name: 'waste_received_m3'},

                    {data: 'waste_received_pcs', name: 'waste_received_pcs'},

                    {data: 'transporter', name: 'transporter'},

                    {data: 'driver', name: 'driver'},

                    {data: 'vehicle', name: 'vehicle'},

                    {data: 'received_by', name: 'received_by'},

                    {data: 'receiving_location', name: 'receiving_location'},

                    {data: 'treatment_location', name: 'treatment_location'},

                    {data: 'disposal_location', name: 'disposal_location'},

                    {data: 'created_by', name: 'created_by'},

                    {data: 'created_at', name: 'created_at'}
                ],
                language: {
                    paginate: {
                        next: '<i class="fa-solid fa-angle-right">',
                        previous: '<i class="fa-solid fa-angle-left">'
                    }
                },
                dom: 'lBfrtip',
			    buttons: [
				    'copyHtml5', 'excelHtml5', 'pdfHtml5', 'csvHtml5'
			    ],
                "footerCallback": function () {
                    var api = this.api();
                    
                    // Remove the formatting to get integer data for summation
                    var intVal = function (i) {
                        return typeof i === 'string' ?
                            i.replace(/[\$,]/g, '') * 1 :
                            typeof i === 'number' ?
                                i : 0;
                    };
                }
            });
        } catch (err) {
            //alert(err);
        }
    }


    function format_money(num) {
        var p = num.toFixed(2).split(".");
        return p[0].split("").reverse().reduce(function(acc, num, i, orig) {
            return num + (num != "-" && i && !(i % 3) ? "," : "") + acc;
        }, "") + "." + p[1];
    }

});