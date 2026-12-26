import React from 'react';
import { createRoot } from "react-dom/client";
import CategoryProperty from './CategoryProperty'
function CategoryPropertyApp(props){
	
	return(
		<React.Fragment>
			<CategoryProperty {...props}/>	        
		</React.Fragment>
	);
}

$( document ).ready(function(){	
	const categoryPropertyBoxContainer = document.querySelector('#CategoryPropertyApp');
	if (categoryPropertyBoxContainer){
		let props = JSON.parse(categoryPropertyBoxContainer.dataset.props);
		const root = createRoot(categoryPropertyBoxContainer);
		root.render(<CategoryPropertyApp {...props}/>);
	}
});