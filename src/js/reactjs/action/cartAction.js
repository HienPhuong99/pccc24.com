export const addCart = (product) => ({
  	type: "ADD_CART",
  	product: product
})

export const removeCart = product_id => ({
  	type: "REMOVE_CART",
  	product_id
})

export const updateCart = (product) => ({
	type: 'UPDATE_CART',
	product: product
})

export const receiveCarts = (cartLists) => ({
	type: "RECEIVE_CART",
	cartLists
})
