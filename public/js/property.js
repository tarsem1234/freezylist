function hasExtension(imgVal) {
    exts = [".jpg", ".jpeg", ".bmp", ".gif", ".png"];
    return (new RegExp('(' + exts.join('|').replace(/\./g, '\\.') + ')$')).test(imgVal);
}
function readURL(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            var imgObject = $(input);
            imgObject.parent().find('.tmpImage').remove();
            if (hasExtension(imgObject.val())) {
                imgObject.parent().append('<img class="tmpImage" src="' + e.target.result + '" />');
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
        $('.upload-img-area').append(html1({copynum: copynumber}));
        copynumber++;

        $('.delete-image').on('click', function (event) {
            console.log('hi');
            $(this).parent('.new-img-area').remove();
        });
    }
});

$(document).ready(function () {
    $('select').select2({
        placeholder: "Please select any option"
    });
    $('form').validate({
        rules: {
            school: {
                required: function () {
                    if ($("#school_district").val() !== '') {
                        return true;
                    } else {
                        return false;
                    }
                }
            }
        },
        errorPlacement: function (error, element) {
            if (element.is(":radio"))
            {
                error.appendTo(element.parents('.rent-radio'));
            } else if (element.is("select.form-control"))
            {
                error.appendTo(element.parents('.formField'));
            } else
            {
                error.insertAfter(element);
            }
        }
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
        if ($('.for_phone').length > 0) {
            if ($('.for_phone').is(':checked')) {
                $('#display_phone-error').hide();
            } else {
                $('#display_phone-error').css("display", "block");
                e.preventDefault();
            }
        }
    });

    $('#phone_label').mouseup(function () {
        if ($('.for_phone').prop("checked") == true) {
            $('#display_phone-error').css("display", "block");
        } else if ($('.for_phone').prop("checked") == false) {
            $('#display_phone-error').hide();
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

});

google.maps.event.addDomListener(window, 'load', function () {
    if ($('#postal_code').length > 0) {
        var place_loc = document.getElementById('postal_code');
        var options = {
            componentRestrictions: {'country': 'us'},
            types: ['(regions)'] // (cities)
        };
        var places = new google.maps.places.Autocomplete(place_loc, options);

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
                    if (type == 'locality' || type == 'sublocality_level_1') {
                        $('#city').val(component.long_name);
                    }
                    if (type == "administrative_area_level_1") {
                        $('#state').val(component.long_name);
                        $('#state_short').val(component.short_name);
                    }
                    if (type == 'postal_code') {
                        $('#postal_code').val(component.long_name);
                    }
                    if (type == 'administrative_area_level_2') {
                        $('#county').val(component.long_name);
                    }
                    if (type == 'street_number') {
                        $('#townhouse').val(component.long_name);
                    }
                });
            });

            // if county empty then remove class disable code
            if ($("#county").val() === "") {
                console.log("empty");
                $("#county").removeClass("not-allow");
            } else if ($("#county").val() !== "") {
                console.log("ne");
                $("#county").addClass("not-allow");
            }
            ;
        });
    }
});