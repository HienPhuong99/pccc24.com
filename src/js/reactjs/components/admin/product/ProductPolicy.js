import React from 'react';
import { createRoot } from "react-dom/client";
import ProductPolicyProduct from './ProductPolicyProduct'
function ProductPolicyApp(props){
	
	return(
		<React.Fragment>
			<ProductPolicyProduct {...props}/>	        
		</React.Fragment>
	);
}

$( document ).ready(function(){	
	const productPolicyProductContainer = document.querySelector('#ProductPolicyProduct');
	if (productPolicyProductContainer){
		let props = JSON.parse(productPolicyProductContainer.dataset.props);
		const root = createRoot(productPolicyProductContainer);
		root.render(<ProductPolicyApp {...props}/>);
	}
});