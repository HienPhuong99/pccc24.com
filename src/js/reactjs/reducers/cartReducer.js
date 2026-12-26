const initialStateCart = {
	cartLists: [],
}

const cartReducer = (state = initialStateCart, action) => {
	switch(action.type){
		case 'ADD_CART':
			var { cartLists } = state; 
			var rs = [];
			var have = false;
			for (var i = 0; i < cartLists.length ; i++) {
				if(cartLists[i].id == action.product.id){
					rs[i] = action.product;
					have = true;					
				}
				else{
					rs[i] = cartLists[i];
				}
			}				 
			if(have){
				return {
					...state,
					cartLists: rs
				}
			}
			else{
				return {
					...state,
					cartLists: [...cartLists, action.product]							
				}
			}
			
		case 'REMOVE_CART':	
			var { cartLists } = state;
		    var newLists = cartLists.filter(product =>
			    product.id !== action.product_id
			)	

			return {
				...state,
				cartLists: newLists,
			}			
			
		case 'UPDATE_CART':
			var { cartLists } = state;
			var newLists = [];
			let exit_product = cartLists.find(o => o.id == action.product.id);
			if (exit_product){		
				for(var i = 0; i < cartLists.length; i ++)
	            {
	                newLists[i] = cartLists[i];
	                if(newLists[i].id == action.product.id)
	                {
	                    newLists[i].quantity = action.product.quantity;
	                }
	            } 
	            return {
					...state,
					cartLists: newLists	
				}
	        }else{	        	
				return {
					...state,
					cartLists: [...cartLists, action.product]	
				}
	        }
			
			
		case 'RECEIVE_CART':
			return {
				...state,
				cartLists: action.cartLists
			}
				
		default: return state
			
	}
}

export default cartReducer;