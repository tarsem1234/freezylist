function hasExtension(imgVal) {
    exts = [".png", ".PNG", ".jpg",".JPG", ".jpeg", ".JPEG",  ".pjpeg",".gif", ".GIF", ".pdf", ".PDF", ".tif", ".tiff", ".TIF", ".TIFF", ".bmp", ".BMP", ".eps", ".EPS", ".raw", ".cr2", " .nef", ".orf", ".sr2"];
    return (new RegExp('(' + exts.join('|').replace(/\./g, '\\.') + ')$')).test(imgVal);
}
function readURL(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            var imgObject = $(input);
            imgObject.parent().find('.tmpImage').remove();
            imgObject.parent().find('.testtmp').remove();
            if (hasExtension(imgObject.val())) {
                imgObject.parent().append('<img class="tmpImage" src="' + e.target.result + '" />');
                imgObject.parent().append('<img class="testtmp" src="' + e.target.result + '" />');
                $('.errorEdit').hide();
                imgObject.parent().find('label.error').remove();
            } else {
                imgObject.parent().append('<span class="tmpImage text text-danger">Image file is not valid</span>');
            }
        }
        reader.readAsDataURL(input.files[0]);
    }
}
$(document).on('change', '.files', function () {
    readURL(this);
});
$(document).on('click', '.file-upload__input', function () {
    $(this).parent().find('.files').trigger('click');
});
$(document).on('click', '.more-button', function (e) {
    $(this).next('.warningText').remove();
    totalImages = $('#stored-photos img').length + $('.new-img-area').length;
    if (totalImages == imagesLimit) {
        $(this).after('<span class="warningText text text-danger">You can upload only ' + imagesLimit + ' images</span>');
    } else {
        var value = parseInt($(".more-option:last").attr('data-value'));
        var copynumber = value + 1;
        var duplic_div = $('#more_image').html();
        html1 = _.template(duplic_div);
        $('.image-holder-col').append(html1({copynum: copynumber}));
        copynumber++;

        $('.delete-image').on('click', function (event) {
            $(this).parent('.new-img-area').remove();
        });
    }
});

$(document).ready(function () {
    // for detecting chrome browser of mac
    if (navigator.userAgent.indexOf('Mac OS X') != -1) {
        if (/chrome/.test(navigator.userAgent.toLowerCase())) { $('body').addClass('mac-chrome'); }
    } else if (navigator.appVersion.indexOf("Win") !=-1) {
        console.log('windows');
        if( navigator.userAgent.toLowerCase().indexOf('firefox') > -1 ){
            $('body').addClass('win-mozilla');
        }
    } else {
        $("body").addClass("pc");
    }
    
    $('select').select2({
        placeholder: "Please select any option"
    });

    $('#home_type').change(function () {
        $('#home_type-error').hide();
    });
    $('#beds').change(function () {
        $('#beds-error').hide();
    });
    $('#baths').change(function () {
        $('#baths-error').hide();
    });
    $('#lotsize').change(function () {
        $('#lotsize-error').hide();
    });
    $('#school_district').change(function () {
        $('#school_district-error').hide();
    });

    $("form").submit(function (e) {
        if ($('.for_agree').length > 0) {
            if ($('.for_agree').is(':checked')) {
                $('#agree-error').hide();
            } else {
                $('#agree-error').css("display", "block");
                e.preventDefault();
            }
        }
    });

    $('#agree_label').mouseup(function () {
        if ($('.for_agree').prop("checked") == true) {
            $('#agree-error').css("display", "block");
        } else if ($('.for_agree').prop("checked") == false) {
            $('#agree-error').hide();
        }
    });

    var myarray = [];
    $('.photo-store-btn').click(function () {
        myarray.push($(this).attr("data-image-id"));
        $(".property-hidden").val(myarray);
        $(this).parent('.photo_holder').remove();
    });
    $('#postal_code').keyup(function(){
        $('#county').val('').trigger('change');
        $('#state').val('');
        $('#city').val('');
        $('#county').find('option').not(':first').remove();
    });
});

google.maps.event.addDomListener(window, 'load', function () {
    
    if ($('#postal_code').length > 0) {
        var place_loc = document.getElementById('postal_code');
        var options = {
            componentRestrictions: {'country': 'us'},
            types: ['(regions)'] // (cities)
        };
        var stateName = null;
        var countyName = null;
        var places = new google.maps.places.Autocomplete(place_loc, options, stateName, countyName);

//    places.setComponentRestrictions({'country': ['us']});

        google.maps.event.addListener(places, 'place_changed', function () {
            $('#county').val('');
            $('#postal_code').val('');
            $('#state').val('');
            $('#city').val('');
            $('#townhouse').val('');
            var place = places.getPlace();
            var address = place.formatted_address;
            var latitude = place.geometry.location.lat();
            var longitude = place.geometry.location.lng();
            var mesg = "Address: " + address;
            mesg += "\nLatitude: " + latitude;
            mesg += "\nLongitude: " + longitude;
            $('#latitude').val(latitude);
            $('#longitude').val(longitude);
            $('body').append("<div id='tmpDiv'>" + place.adr_address + "</div>");
            $('#street_address').val($('#tmpDiv').find('span.street-address').text());
            $('#tmpDiv').remove();
            var address_components = place.address_components;
            $.each(address_components, function (index, component, e) {
                var types = component.types;
                $.each(types, function (index, type) {
                    if (type == 'locality' || type == 'sublocality_level_1'|| type == "administrative_area_level_3") {
                        $('#city').val(component.long_name);
                    }
                    if (type == "administrative_area_level_1") {
                        $('#state').val(component.long_name);
                        stateName = component.long_name;
                        $('#state_short').val(component.short_name);
                    }
                    if (type == 'postal_code') {
                        $('#postal_code').val(component.long_name);
                    }
                    if (type == 'administrative_area_level_2') {
                        countyName = component.long_name;
//                        $('#county').val(component.long_name);
                    }
                    if (type == 'street_number') {
                        $('#townhouse').val(component.long_name);
                    }
                });
            });
            // if county empty then remove class disable code
            if ($("#county").val() === "") {
                $("#county").removeClass("not-allow");
            } else if ($("#county").val() !== "") {
                $("#county").addClass("not-allow");
            }

            var schoolDistrict = $('#district-route-name').attr('data-district_route_name');
            $.ajax({
                type: "get",
                url: schoolDistrict,
                data: {
                    state: stateName
                },
                success: function (response) {
                    $('#school_district').children('option').not(':first').remove();
                    $('#school_district').append(response.schoolDistrict);
                }
            });
            var getCounties = $('#county').attr('data-get_counties');
            $.ajax({
                type: "get",
                url: getCounties,
                data: {
                    state: stateName,
                    county: countyName
                },
                success: function (response) {
                    $('#county').prop('disabled',false);
                    $('#county').children('option').remove();
                    $('#county').append($('<option value>Select County</option>'));
                    $.each(response.counties, function (i, item) {
                        $('#county').append($('<option>', {
                            value: item,
                            text : i
                        }));
                    });
                }
            });
        });
    }
});
//var placeSearch, autocomplete;
//
//var componentForm = {
//  street_number: 'short_name',
//  route: 'long_name',
//  locality: 'long_name',
//  administrative_area_level_1: 'short_name',
//  country: 'long_name',
//  postal_code: 'short_name'
//};
//
//function initAutocomplete() {
//  // Create the autocomplete object, restricting the search predictions to
//  // geographical location types.
//  autocomplete = new google.maps.places.Autocomplete(
//      document.getElementById('autocomplete'), {types: ['geocode']});
//
//  // Avoid paying for data that you don't need by restricting the set of
//  // place fields that are returned to just the address components.
//  autocomplete.setFields(['address_component']);
//
//  // When the user selects an address from the drop-down, populate the
//  // address fields in the form.
//  autocomplete.addListener('place_changed', fillInAddress);
//}
//
//function fillInAddress() {
//  // Get the place details from the autocomplete object.
//  var place = autocomplete.getPlace();
//
//  for (var component in componentForm) {
//    document.getElementById(component).value = '';
//    document.getElementById(component).disabled = false;
//  }
//
//  // Get each component of the address from the place details,
//  // and then fill-in the corresponding field on the form.
//  for (var i = 0; i < place.address_components.length; i++) {
//    var addressType = place.address_components[i].types[0];
//    if (componentForm[addressType]) {
//      var val = place.address_components[i][componentForm[addressType]];
//      document.getElementById(addressType).value = val;
//    }
//  }
//}
//
//// Bias the autocomplete object to the user's geographical location,
//// as supplied by the browser's 'navigator.geolocation' object.
//function geolocate() {
//  if (navigator.geolocation) {
//    navigator.geolocation.getCurrentPosition(function(position) {
//      var geolocation = {
//        lat: position.coords.latitude,
//        lng: position.coords.longitude
//      };
//      var circle = new google.maps.Circle(
//          {center: geolocation, radius: position.coords.accuracy});
//      autocomplete.setBounds(circle.getBounds());
//    });
//  }
//}
