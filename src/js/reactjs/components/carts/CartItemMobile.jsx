import React, { useState, useEffect } from 'react';
import Icon from '@/reactjs/widgets/Icon'
function CartItemMobile(props) {

	let { product, index } = props;
	const [quantity, setQuantity] = useState(props.product.quantity)

	useEffect(() => {		
		setQuantity(product.quantity)		
	}, [product.quantity])	

	const changeQuantity = (e) => {
		let new_quantity = parseInt(e.target.value);
		setQuantity(new_quantity)
		props.updateQuantity({product_id: product.id, quantity: new_quantity})	
	}

	const upQuantity = (e) => {
		let new_quantity = quantity + 1
		setQuantity(new_quantity)
		props.updateQuantity({product_id: product.id, quantity: new_quantity})
	}

	const downQuantity = (e) => {		
		let new_quantity = (quantity == 1) ? 1 : (quantity - 1)
		setQuantity(new_quantity)
		props.updateQuantity({product_id: product.id, quantity: new_quantity})
	}
	

	return (
		<div className="border-b py-4 flex gap-5 justify-between">
                                
            <div className="text-sm flex gap-5">
                <div className="relative w-14 h-14 min-w-14">
                    <img alt="Giỏ hàng" className="w-14 h-14 rounded border" 
                     src={imagePath(product.imageFile, 'products', 'thumbs')} />
                </div>
                <div>
                    <span>{product.name}</span>
                    <div className="text-amber-600">
                        {formatMoney(product.price*product.quantity,0)}đ
                    </div>
	                <div className="flex gap-3 mt-2">	
						<span onClick={() => downQuantity()} className="rounded cursor-pointer border hover:bg-slate-100 p-2 w-8 h-8 flex items-center justify-center">
							<Icon name="minus" className="w-4 h-4"/>
						</span>
						<input type="text" className="border rounded w-16 text-center" value={quantity} onChange={(e) => changeQuantity(e)}/>
						<span onClick={() => upQuantity()} className="rounded cursor-pointer border hover:bg-slate-100 p-2 w-8 h-8 flex items-center justify-center">
							<Icon name="plus" className="w-4 h-4"/>
						</span>	
					</div>
				</div>
            </div>
            
    	</div>
	);
	
}

export default CartItemMobile;