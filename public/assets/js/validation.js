$(document).ready(function () {
    if ($("#category_form").length > 0) {
        $("#category_form").validate({
            rules: {
                category_name: {
                    required: true,
                },
                description: {
                    required: true,
                },
                meta_title: {
                    required: true,
                },
                meta_keywords: {
                    required: true,
                },
                meta_description: {
                    required: true,
                },
            },
            messages: {
                category_name: {
                    required: "Please enter category name!",
                },
                description: {
                    required: "Please write category description!",
                },
                meta_title: {
                    required: "Please enter meta title!",
                },
                meta_keywords: {
                    required: "Please enter meta keywords!",
                },
                meta_description: {
                    required: "Please enter meta description!",
                },
            },
            showErrors: function (errorMap, errorList) {
                $(".spinner-border").addClass("d-none");
                this.defaultShowErrors();
            },
            submitHandler: function (form) {
                $(".save_spinner").removeClass("d-none");
                form.submit();
            },
        });
    }

    if ($("#brand_form").length > 0) {
        $("#brand_form").validate({
            rules: {
                brand_name: {
                    required: true,
                },
                description: {
                    required: true,
                },
                meta_title: {
                    required: true,
                },
                meta_keywords: {
                    required: true,
                },
                meta_description: {
                    required: true,
                },
            },
            messages: {
                brand_name: {
                    required: "Please enter brand name!",
                },
                description: {
                    required: "Please write brand description!",
                },
                meta_title: {
                    required: "Please enter meta title!",
                },
                meta_keywords: {
                    required: "Please enter meta keywords!",
                },
                meta_description: {
                    required: "Please enter meta description!",
                },
            },
            showErrors: function (errorMap, errorList) {
                $(".spinner-border").addClass("d-none");
                this.defaultShowErrors();
            },
            submitHandler: function (form) {
                $(".save_spinner").removeClass("d-none");
                form.submit();
            },
        });
    }
    if ($("#product_form").length > 0) {
        $("#product_form").validate({
            rules: {
                product_name: {
                    required: true,
                },
                category_id: {
                    required: true,
                },
                brand_id: {
                    required: true,
                },
                price: {
                    required: true,
                },
                tax: {
                    required: true,
                },
                discount: {
                    required: true,
                },
                weight: {
                    required: true,
                },
                weight_type: {
                    required: true,
                },
                stock_quantity: {
                    required: true,
                },
                description: {
                    required: true,
                },
                meta_title: {
                    required: true,
                },
                meta_keywords: {
                    required: true,
                },
                meta_description: {
                    required: true,
                },
                variants_type: {
                    required: true,
                },
                delivery_option: {
                    required: true,
                },
            },
            messages: {
                product_name: {
                    required: "Please enter product name!",
                },
                description: {
                    required: "Please write description!",
                },
                brand_id: {
                    required: "Please select brand!",
                },
                category_id: {
                    required: "Please select category!",
                },
                price: {
                    required: "Please enter product price!",
                },
                tax: {
                    required: "Please enter tax (%)!",
                },
                discount: {
                    required: "Please enter tax (%)!",
                },
                weight: {
                    required: "Please enter weight!",
                },
                weight_type: {
                    required: "Please select weight type!",
                },
                stock_quantity: {
                    required: "Please enter stock quantity!",
                },
                meta_title: {
                    required: "Please enter meta title!",
                },
                meta_keywords: {
                    required: "Please enter meta keywords!",
                },
                meta_description: {
                    required: "Please enter meta description!",
                },
                variants_type: {
                    required: "Please select varitents type!",
                },
                delivery_option: {
                    required: "Please select delivery options!",
                },
            },
            showErrors: function (errorMap, errorList) {
                $(".spinner-border").addClass("d-none");
                this.defaultShowErrors();
            },
            submitHandler: function (form) {
                $(".save_spinner").removeClass("d-none");
                form.submit();
            },
        });
    }
});
