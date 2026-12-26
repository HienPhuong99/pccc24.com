import React, { useState, useEffect } from 'react';
import { render } from 'react-dom';
import { Provider } from 'react-redux';

import store from '../../redux/cartRedux';
import CartLeftMobile from './CartLeftMobile';
import CartRight from './CartRight';
function CartIndexMobileApp(props){
	return(
		<Provider store={store}>	
			<div className="cart-index">
				<div className="left-cart-index"> 
					<CartLeftMobile {...props} />
				</div>
				<div className="right-cart-index">
					<CartRight {...props} />
				</div>
			</div>
		</Provider>
	);
}

$( document ).ready(function(){	
	const cartIndexMobileContainer = document.querySelector('#CartIndexMobile');
	if (cartIndexMobileContainer){
		let props = JSON.parse(cartIndexMobileContainer.dataset.props);
		render(<CartIndexMobileApp {...props}/>, cartIndexMobileContainer);
	}
});