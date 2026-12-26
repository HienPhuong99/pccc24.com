var CharNumber = new Array(" không "," một "," hai "," ba "," bốn "," năm "," sáu "," bảy "," tám "," chín ");
var MoneyArray = new Array( "", " nghìn", " triệu", " tỷ", " nghìn tỷ", " triệu tỷ");

window.readThreeNumber = function(baso){
    var tram;
    var chuc;
    var donvi;
    var KetQua = "";
    tram    = parseInt(baso/100);
    chuc    = parseInt((baso%100)/10);
    donvi   = baso%10;

    if(tram == 0 && chuc == 0 && donvi == 0) return "";
    
    if(tram != 0){
        KetQua += CharNumber[tram] + " trăm ";
        if ((chuc == 0) && (donvi != 0)) KetQua += " linh ";
    }

    if ((chuc != 0) && (chuc != 1)){
            KetQua += CharNumber[chuc] + " mươi";
            if ((chuc == 0) && (donvi != 0)) KetQua = KetQua + " linh ";
    }
    if (chuc == 1) KetQua += " mười ";

    switch (donvi){
        case 1:
            if ((chuc != 0) && (chuc != 1)){
                KetQua += " mốt ";
            }
            else{
                KetQua += CharNumber[donvi];
            }
            break;
        case 5:
            if (chuc == 0){
                KetQua += CharNumber[donvi];
            }
            else{
                KetQua += " lăm ";
            }
            break;
        default:
            if (donvi != 0){
                KetQua += CharNumber[donvi];
            }
            break;
        }
    return KetQua;
}

window.moneyString = function(money){
    money = money.replace(new RegExp(/\.|,/,'g'),'')
    var lan = 0;
    var i   = 0;
    var so  = 0;
    var result = "";
    var tmp = "";
    var position = new Array();
    if(money < 0) return "!";
    if(money == 0) return "không đồng";
    if(money > 0){
        so = money;
    }
    else{
        so = -money;
    }
    if (money > 8999999999999999){
        return "Số quá lớn!";
    }

    position[5] = Math.floor(so / 1000000000000000);
    if(isNaN(position[5]))
        position[5] = "0";
    so = so - parseFloat(position[5].toString()) * 1000000000000000;

    position[4] = Math.floor(so / 1000000000000);
    if(isNaN(position[4]))
        position[4] = "0";
    so = so - parseFloat(position[4].toString()) * 1000000000000;
    position[3] = Math.floor(so / 1000000000);
    if(isNaN(position[3]))
        position[3] = "0";
    so = so - parseFloat(position[3].toString()) * 1000000000;
    position[2] = parseInt(so / 1000000);
    if(isNaN(position[2]))
        position[2] = "0";
    position[1] = parseInt((so % 1000000) / 1000);

    if(isNaN(position[1]))
        position[1] = "0";
    position[0] = parseInt(so % 1000);

    if(isNaN(position[0]))
        position[0] = "0";
    if (position[5] > 0){
        lan = 5;
    }
    else if (position[4] > 0){
        lan = 4;
    }
    else if (position[3] > 0){
        lan = 3;
    }
    else if (position[2] > 0){
        lan = 2;
    }
    else if (position[1] > 0){
        lan = 1;
    }
    else{
        lan = 0;
    }

    for (i = lan; i >= 0; i--){
       tmp = readThreeNumber(position[i]);
       result += tmp;
       if (position[i] > 0) result += MoneyArray[i];
       if ((i > 0) && (tmp.length > 0)) result += ','
    }
    if (result.substring(result.length - 1) == ','){
        result = result.substring(0, result.length - 1);
    }
    result = result.substring(1,2).toUpperCase()+ result.substring(2);
    return result + ' đồng';
}