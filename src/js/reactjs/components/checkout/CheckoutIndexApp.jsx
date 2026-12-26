import React, { useState, useEffect } from 'react';
import { render } from 'react-dom';

function CheckoutIndexApp({user}){

	const [name, setName] = useState(user ? user.name : '')
	const [email, setEmail] = useState(user ? user.email : '')
	const [phone, setPhone] = useState(user ? user.phone : '')
	const [address, setAddess] = useState(user ? user.address : '')
	const [delivery, setDelivery] = useState(1);
	const [paymentMethod, setPaymentMethod] = useState(1);
	const [carts, setCarts] = useState([])

	useEffect(() => {
      	axios.get('/v1/carts')
    	   .then((response) => {
    	       setCarts(response.data.carts_details);
    	   })
    	   .catch(function (error) {
    	       console.log(error);
    	   });
    }, [])

    let total = 0;
	for(var i = 0; i < carts.length; i ++){
		let order_quantity = parseInt(carts[i].quantity);
		let order_price	   = parseInt(carts[i].price);
        if(order_price){
		  total +=  order_price * order_quantity;
	    } 
    }

    const submitCart = (e) => {
    	e.preventDefault();

    	if(name == '' || phone == '') {
    		CustomAlert({
    			title: 'Thông báo', 
    			body: 'Chưa điền đủ thông tin bắt buộc',
    			danger: true
    		});
    		return;
    	}

    	if(carts.length == 0){
    		CustomAlert({
    			title: 'Thông báo', 
    			body: 'Chưa có mục nào trong giỏ hàng',
    			danger: true
    		});
    		return;
    	}

    	let formData = new FormData(e.target)

    	formData.append('order[payment_method]', paymentMethod)
    	formData.append('order[delivery_method]', delivery)


    	axios.post('v1/orders', formData)
    	.then((response) => {
    		CustomAlert({
    			title: 'Thông báo',
    			'body': response.data.message
    		}, () => {
    			window.location.href = response.data.redirect
    		})
    	})
    }

	return(
		<form onSubmit={(e) => submitCart(e)}>
		<div className="grid gap-10 border-t pt-5 lg:grid-cols-9 xs-s:grid-cols-1">
			<div className="col-span-3 "> 
				<b>Thông tin khách hàng</b>
				
                <div className="mt-5">
                    <input name="order[name]" placeholder="Họ tên(*)" required className="w-full px-3 py-2 rounded border hover:border-slate-700" value={name} onChange={(e) => setName(e.target.value)}/>
                </div>
                <div className="mt-5">
                   
                    <input name="order[phone]" placeholder="Điện thoại(*)" required className="w-full px-3 py-2 rounded border hover:border-slate-700" value={phone} onChange={(e) => setPhone(e.target.value)}/>
                </div>
                <div className="mt-5">
                    <input name="order[email]" placeholder="Email" className="w-full px-3 py-2 rounded border hover:border-slate-700" value={email} onChange={(e) => setEmail(e.target.value)}/>
                </div>
                <div className="mt-5">
                    <input name="order[address]" placeholder="Địa chỉ" className="w-full px-3 py-2 rounded border hover:border-slate-700" value={address} onChange={(e) => setAddess(e.target.value)}/>
                </div>
                <div className="mt-5">
                    <textarea name="order[content]" placeholder="Ghi chú..." rows="5" className="w-full px-3 py-2 rounded border hover:border-slate-700"></textarea>
                </div>
	            
			</div>
			<div className="col-span-3"> 
				<b>Hình thức vận chuyển</b>
				<div className="mt-5 mb-5">
					<div onClick={() => setDelivery(1)} className="flex items-center gap-4 border p-3 rounded mb-5 bg-white cursor-pointer">
						<span className={`${delivery == 1 ? "bg-sky-500" : ''} border rounded-full h-5 w-5 flex items-center justify-center cursor-pointer`}>
							{delivery == 1 &&
							<span className="bg-white border rounded-full h-2 w-2 flex"></span>
							}
						</span>
						<span>Giao hàng tận nơi</span>
					</div>
					<div onClick={() => setDelivery(2)} className="flex items-center gap-4 border p-3 rounded bg-white cursor-pointer">
						<span className={`${delivery == 2 ? "bg-sky-500" : ''} border rounded-full h-5 w-5 flex items-center justify-center cursor-pointer`}>
							{delivery == 2 &&
							<span className="bg-white border rounded-full h-2 w-2 flex"></span>
							}
						</span>
							
						<span>Nhận tại cửa hàng</span>
					</div>
				</div>

				<b>Hình thức thanh toán</b>
				<div className="mt-5">
					<div onClick={() => setPaymentMethod(1)} className="flex items-center gap-4 border p-3 rounded mb-5 bg-white cursor-pointer">
						<span className={`${paymentMethod == 1 ? "bg-sky-500" : ''} border rounded-full h-5 w-5 flex items-center justify-center cursor-pointer`}>
							{paymentMethod == 1 &&
							<span className="bg-white border rounded-full h-2 w-2 flex"></span>
							}
						</span>
						<span>Thanh toán khi nhận hàng</span>
					</div>
				</div>

				<div className="mt-5 text-slate-400">
					Lưu ý: Phí vận chuyển sẽ được tính sau khi đặt hàng và nhân viên chúng tôi sẽ thông báo cụ thể cho quý khách.
				</div>
			</div>
			<div className="col-span-3"> 
				<b>Đơn hàng ({carts.length} sản phẩm)</b>
				<div>
					{carts.map((cart,i) => {
						return <div key={i} className="border-b py-4 flex gap-5 justify-between">
								
								<div className="text-sm flex gap-5">
									<div className="relative w-14 h-14 min-w-14">
										<img alt="Giỏ hàng" className="w-14 h-14 rounded border" 
										 src={imagePath(cart.imageFile, 'products', 'thumbs')} />
										<span className="absolute -top-1 -right-1 bg-amber-500 text-white w-4 h-4 flex items-center justify-center rounded text-sm">{cart.quantity}</span>
									</div>
									<span>{cart.name}</span>
								</div>
								<div className="text-amber-600">
									{formatMoney(cart.price*cart.quantity,0)}đ
								</div>
						</div>
					})}
				</div>

				<div className="pt-3 flex justify-between">
					<span>Tạm tính</span>
					<span className="text-amber-600 text-lg">{formatMoney(total,0)}đ</span>
				</div>

				<div className="flex justify-between mt-3">
					<a className="rounded bg-sky-500 hover:bg-sky-400 text-white hover:text-slate-100 py-2 px-4" href={routePath('carts.index')}>Quay lại giỏ hàng</a>
					<button className="rounded bg-indigo-500 hover:bg-indigo-400 text-white hover:text-slate-100 py-2 px-4">Đặt hàng</button>
				</div>
			</div>
		</div>
		</form>
	);
}

$( document ).ready(function(){	
	const checkoutIndexContainer = document.querySelector('#CheckoutIndex');
	if (checkoutIndexContainer){
		let props = JSON.parse(checkoutIndexContainer.dataset.props);
		render(<CheckoutIndexApp {...props}/>, checkoutIndexContainer);
	}
});