;(function($) {
    
    $.fn.formatCurrency = function(paras) {
       
        var defaultParas = {
            decimalCount: 0,
            decimal: ',',
            thousands: '.',
        };

        paras = $.extend({}, defaultParas, paras);

        $(this).each(function() {
            let $that = $(this);
            
            $that.on('focus', function(){
                //let pure = $that.val();
                //$that.val(pure.replace(new RegExp(/\.|,/,'g'),''));
            });

            $that.on('input', function(){
                let amountString = $that.val().replace(new RegExp(/\.|,/,'g'),'');
                let amount = parseInt(amountString); 
                let money   = 0;
                try {
                    let decimalCount = Math.abs(paras.decimalCount);
                    decimalCount = isNaN(decimalCount) ? 2 : decimalCount;

                    const negativeSign = amount < 0 ? '-' : '';

                    let i = parseInt(
                      (amount = Math.abs(Number(amount) || 0).toFixed(decimalCount)),
                    ).toString();
                    let j = i.length > 3 ? i.length % 3 : 0;

                    money = (
                      negativeSign +
                      (j ? i.substr(0, j) + paras.thousands : '') +
                      i.substr(j).replace(/(\d{3})(?=\d)/g, '$1' + paras.thousands) +
                      (decimalCount
                        ? paras.decimal +
                          Math.abs(amount - i)
                            .toFixed(decimalCount)
                            .slice(2)
                        : '')
                    );
                    if(money != 0){
                        $that.val(money)
                    }
                } catch (e) {
                    console.log(e);
                }                
            })
        })
    }
})(jQuery);
