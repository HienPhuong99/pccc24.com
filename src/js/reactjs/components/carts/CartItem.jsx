import React, { useState, useEffect } from 'react';
import Icon from '@/reactjs/widgets/Icon'
function CartItem(props) {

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

	const upQuantity = () => {
		let new_quantity = quantity + 1
		setQuantity(new_quantity)
		props.updateQuantity({product_id: product.id, quantity: new_quantity})
	}

	const downQuantity = () => {		
		let new_quantity = (quantity == 1) ? 1 : (quantity - 1)
		setQuantity(new_quantity)
		props.updateQuantity({product_id: product.id, quantity: new_quantity})
	}
	

	return (
		<tr className="border-b bg-white">
			<td className="p-2">{index}</td>
			<td className="p-2">
				<div className="flex gap-10">
					<div className="w-32">
						<a href={routePath('products.show', {slug: product.slug, id: product.id})}>
							<img alt="Giỏ hàng" className="w-32" 
								 src={imagePath(product.imageFile, 'products', 'thumbs')} />
						</a>
					</div>
					<div className="grid">
						<a className="text-amber-600 hover:text-amber-400" target="_blank" href={routePath('products.show', {slug: product.slug, id: product.id})}>
							{product.name}							
						</a>
						<span className="mt-2">
							<span className="cursor-pointer text-red-600 text-sm" onClick={() => props.removeCart(product.id)}>
								<Icon name="trash" className="h-4 w-4" />
							</span>
						</span>
					</div>	
				</div>				
			</td>
			<td className="text-right p-2">
				{formatMoney(product.price, 0)}đ
			</td>
			<td className="p-2">		
				<div className="flex gap-3">	
					<span onClick={() => downQuantity()} className="rounded cursor-pointer border hover:bg-slate-100 p-2 w-8 h-8 flex items-center justify-center">
						<Icon name="minus" className="w-4 h-4"/>
					</span>
					<input type="text" className="border rounded w-16 text-center" value={quantity} onChange={(e) => changeQuantity(e)}/>
					<span onClick={() => upQuantity()} className="rounded cursor-pointer border hover:bg-slate-100 p-2 w-8 h-8 flex items-center justify-center">
						<Icon name="plus" className="w-4 h-4"/>
					</span>		
					
				</div>
			</td>
			
			<td className="text-right text-yellow-600 p-2">
				{formatMoney(product.price*product.quantity,0)}đ
			</td>				
		</tr>
	);
	
}

export default CartItem;