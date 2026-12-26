import React, { useState, useEffect } from 'react';
import { render } from 'react-dom';
import { Provider } from 'react-redux';

import store from '../../redux/cartRedux';
import CartLeft from './CartLeft';
import CartRight from './CartRight';
function CartIndexApp(props){
	return(
		
		<Provider store={store}>	
			<div className="grid">
				<div className="col-span-1"> 
					<CartLeft {...props} />
				</div>
			</div>
		</Provider>
	);
}

$( document ).ready(function(){	
	const cartIndexContainer = document.querySelector('#CartIndex');
	if (cartIndexContainer){
		let props = JSON.parse(cartIndexContainer.dataset.props);
		render(<CartIndexApp {...props}/>, cartIndexContainer);
	}
});