import { combineReducers, createStore } from 'redux';

import cartReducer from '../reducers/cartReducer';
const cartStore = combineReducers({
	cartReducer: cartReducer,	
})
const cartRedux = createStore(cartStore);

export default cartRedux;
