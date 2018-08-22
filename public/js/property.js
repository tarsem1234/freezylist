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
    if ($('.new-img-area').length == 10) {
        $(this).after('<span class="warningText text text-danger">You can upload only 10 images</span>');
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