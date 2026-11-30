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
            
            console.log("Bho chissa");
            $(element).on('focus', function()
            {
                $(this).data("DateTimePicker").show();
            });
            
            $(element).on('dp.change', function()
            {
                console.log($(element).val())
                scope.$apply(function()
                {
                    ngModel.$setViewValue($(element).val());
                    ngModel.$render();
                });
                console.log(ngModel);
            });

            //Local event change
            $(element).on('blur', function () {

                


                /*// returns moments.js format object
                scope.dateTime = new Date(elem.data("DateTimePicker").getDate().format());
                // Global change propagation
                $rootScope.$broadcast("emit:dateTimePicker", {
                    location: scope.location,
                    action: 'changed',
                    dateTime: scope.dateTime,
                    example: scope.useCurrent
                });
                scope.$apply();*/
            });
        }
    };
}
