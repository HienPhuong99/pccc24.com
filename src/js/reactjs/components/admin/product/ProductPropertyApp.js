import React from 'react';
import { createRoot } from "react-dom/client";
import ProductProperty from './ProductProperty'
function ProductPropertyApp(props){
	
	return(
		<React.Fragment>
			<ProductProperty {...props}/>	        
		</React.Fragment>
	);
}

$( document ).ready(function(){	
	const productPropertyContainer = document.querySelector('#ProductProperty');
	if (productPropertyContainer){
		let props = JSON.parse(productPropertyContainer.dataset.props);
		const root = createRoot(productPropertyContainer);
		root.render(<ProductPropertyApp {...props}/>);
	}
});