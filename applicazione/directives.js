app.directive('jsDatetimepicker', dateTimePicker);
function dateTimePicker($rootScope) {
    return {
        require: '?ngModel',
        restrict: 'AE',
        link: function (scope, element, attrs, ngModel) {
            var format = typeof attrs.format != 'undefined' ?  attrs.format : 'HH:mm';
            
            jQuery(element).datetimepicker({
                format: format,
                locale: moment.locale(),
                useCurrent: true,
                allowInputToggle: true,
                icons: {
                    time: 'glyphicon glyphicon-time',
                    date: 'glyphicon glyphicon-calendar',
                    up: 'fas fa-angle-up fa-2x',
                    down: 'fas fa-angle-down fa-2x',
                    previous: 'fas fa-angle-left',
                    next: 'fas fa-angle-right',
                    today: 'glyphicon glyphicon-screenshot',
                    clear: 'glyphicon glyphicon-trash',
                    close: 'glyphicon glyphicon-remove'
                } 
            })

            $(element).on('focus', function()
            {
                $(this).data("DateTimePicker").show();
            });
            
            $(element).on('dp.change', function()
            {
                scope.$apply(function()
                {
                    ngModel.$setViewValue($(element).val());
                    ngModel.$render();
                });
            });

            //Local event change
            $(element).on('blur', function () {
            });
        }
    };
}


app.directive('jsSelect2', iniSelect2);
function iniSelect2($rootScope) {
    return {
        require: '?ngModel',
        restrict: 'AE',
        link: function (scope, element, attrs, ngModel) {

            $(element).select2({
                placeholder: 'Seleziona',
                dropdownAutoWidth: true,
                width: 'resolve'
            });
            
            $(element).on('change', function() {
                 var val = $(element).val();
                 scope.$apply(function() {
                     ngModel.$setViewValue(val);
                 });
            });
            
            ngModel.$render = function() {
                 //if this is called, the model was changed outside of select, and we need to set the value
                //not sure what the select2 api is, but something like:
                element.value = ngModel.$viewValue;
            }
        }
    };
}
