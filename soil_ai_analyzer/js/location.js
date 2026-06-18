(function ($, Drupal, once) {

    Drupal.behaviors.soilLocation = {

        attach: function (context) {

            once('soil-location', 'body', context).forEach(function () {

                console.log("Behavior Loaded");

                // ----------------------------
                // LOCATION
                // ----------------------------

                if (navigator.geolocation) {

                    navigator.geolocation.getCurrentPosition(function(position){

                        let lat = position.coords.latitude;
                        let lon = position.coords.longitude;

                        $('#latitude').val(lat);
                        $('#longitude').val(lon);

                        fetch(
                            "https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat="+lat+"&lon="+lon
                        )
                        .then(r=>r.json())
                        .then(function(data){

                            let a=data.address;

                            let location='';

                            if(a.city)
                                location+=a.city+', ';
                            else if(a.town)
                                location+=a.town+', ';
                            else if(a.village)
                                location+=a.village+', ';

                            if(a.state)
                                location+=a.state+', ';

                            location+=a.country;

                            $('#location_name').val(location);

                        });

                    });

                }

                // ----------------------------
                // SKELETON LOADING ON ANALYZE
                // ----------------------------

                $(document).on('submit', '#soil-analysis-form', function () {

                    // Hide any previous result set and show the skeleton
                    // placeholder immediately. Since this is a normal
                    // (non-AJAX) form submission, the browser keeps this
                    // page painted until the new one (with real results)
                    // finishes loading on the server.
                    $('#geosoil-results').hide();
                    $('#geosoil-skeleton').addClass('is-visible');
                    $('#geosoil-submit-wrap').addClass('is-loading');

                    $('html, body').animate(
                        { scrollTop: $('#geosoil-skeleton').offset().top - 24 },
                        300
                    );

                });

                // ----------------------------
                // CROP POPUP
                // ----------------------------

                $(document).on('click','.crop-report-link',function(e){

    e.preventDefault();

    let crop=JSON.parse($(this).attr('data-crop'));

    $('#cropTitle').text(
        "🌾 "+crop.crop_name+" Cost & Profit Report"
    );

    $('#cropReportBody').html(`

        <table class="table table-bordered">

        <tr>

            <th>Estimated Cost / Acre</th>

            <td>${crop.estimated_cost_per_acre}</td>

        </tr>

        <tr>

            <th>Estimated Yield / Acre</th>

            <td>${crop.estimated_yield_per_acre}</td>

        </tr>

        <tr>

            <th>Market Price</th>

            <td>${crop.expected_market_price}</td>

        </tr>

        <tr>

            <th>Expected Revenue</th>

            <td>${crop.expected_revenue}</td>

        </tr>

        <tr>

            <th>Expected Profit</th>

            <td>${crop.expected_profit}</td>

        </tr>

        <tr>

            <th>ROI</th>

            <td>${crop.roi}</td>

        </tr>

        </table>

        <br>

        <b>Why this crop?</b>

        <p>${crop.reason}</p>

    `);

    $('#cropReportModal').fadeIn();
});
// Close button
$(document).on('click', '.close-modal', function () {

    $('#cropReportModal').fadeOut();

});


// Click outside modal
$(document).on('click', function (e) {

    if ($(e.target).is('#cropReportModal')) {

        $('#cropReportModal').fadeOut();

    }

});

                 

                 

            });

        }

    };

})(jQuery, Drupal, once);