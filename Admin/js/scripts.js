$(document).ready(function() {
    $("#edit_room_form").validate({
        rules: {
            team: {
                required: true,
            },
            room_name: {
                required: true,
                minlength: 3,
                maxlength: 50
            },
            feature_name: {
                required: true,
                minlength: 3,
                maxlength: 50
            },
            facilities_name: {
                required: true,
                minlength: 3,
                maxlength: 50
            },
            adults_number: {
                required: true,
                min: 1
            },
            children_number: {
                required: true,
                min: 0
            }
        },
        messages: {
            team: {
                required: "Please upload a photo.",
            },
            room_name: {
                required: "Please enter the room name.",
                minlength: "Room name must be at least 3 characters long.",
                maxlength: "Room name cannot exceed 50 characters."
            },
            feature_name: {
                required: "Please enter the feature name.",
                minlength: "Feature name must be at least 3 characters long.",
                maxlength: "Feature name cannot exceed 50 characters."
            },
            facilities_name: {
                required: "Please enter the facilities name.",
                minlength: "Facilities name must be at least 3 characters long.",
                maxlength: "Facilities name cannot exceed 50 characters."
            },
            adults_number: {
                required: "Please enter the number of adults.",
                min: "There must be at least one adult."
            },
            children_number: {
                required: "Please enter the number of children.",
                min: "The number of children cannot be negative."
            }
        },
        errorPlacement: function(error, element) {
            error.addClass("text-danger");
            error.insertAfter(element);
        },
        highlight: function(element) {
            $(element).addClass("is-invalid");
        },
        unhighlight: function(element) {
            $(element).removeClass("is-invalid");
        }
    });
});