import React, { Component, useState, useEffect } from 'react';
import { connect } from 'react-redux';
import CartItemMobile from './CartItemMobile';
import { receiveCarts, updateCart, removeCart } from '../../action/cartAction';

function CartLeftMobile(props) {

	useEffect(() => {
      	axios.get('/v1/carts')
    	   .then((response) => {
    	       setData(response.data);
    	   })
    	   .catch(function (error) {
    	       console.log(error);
    	   });
    }, [])

    const setData = (data) => {
        props.dispatch(receiveCarts(data.carts_details))
    }

    const removeCartItem = (id) => {
      	let conf = {            
              title: "Thông báo",
              body: "Xóa sản phẩm này?",
        };

        CustomConfirm(conf, (confirmed) => {          
            if (confirmed) {
                axios.delete(`/v1/carts/${id}`)
                .then(response => {
                    removeCartDetail(id);
                })
                .catch(function (error) {
                    console.log(error.response.data);
                });  
            } else {
                
            }
        });
    }


    const updateQuantity = (params) => {   
      	axios.post(`/v1/carts/${params.product_id}`, params)
      	.then((response) => {
      		addCartDetail(response.data.item);
      		showSuccess();
      	})
    }

    const addCartDetail = (product) => {
        props.dispatch(updateCart(product));
    }

    const removeCartDetail = (product_id) => {
        props.dispatch(removeCart(product_id))
    }

	let {  cartLists } = props;    

	let total = 0;
	for(var i = 0; i < cartLists.length; i ++){
		let order_quantity = parseInt(cartLists[i].quantity);
		let order_price	   = parseInt(cartLists[i].price);
		if(order_price){
          total +=  order_price * order_quantity;
        } 
	} 

	return (		
		<React.Fragment>   
            {cartLists.length > 0 ?
			<div className="InfoCart">
                <div className="TitleCart">
                    Giỏ hàng ({cartLists.length})
                </div>
                <div className="show-cart">
                    <div className="tbCartListMobile">
                        {cartLists.map((product, index) =>{
                                return <CartItemMobile product={product} 
                                                key={index} 
                                                index={index + 1} 
                                                removeCart={(id) => removeCartItem(id)}
                                                updateQuantity={(params) => updateQuantity(params)} />
                        })}
                        <div className="first text-right pt-2 pb-2 display-flex flex-justify-between">
                            <span>Tổng tiền</span> <b className="ml-3">{formatMoney(total)}đ</b>
                        </div>
                    </div>
                </div>
            </div>
            :
            <div className="pt-3 pb-3 text-very-large">
                Chưa có sản phẩm nào trong giỏ hàng
            </div>
            }
     	</React.Fragment>
	);

}

const mapStateToProps = state => {
    return {
        cartLists: state.cartReducer.cartLists,        
    }
}

const mapDispatchToProps = dispatch => ({
    dispatch
})

export default connect(
    mapStateToProps,
    mapDispatchToProps
)(CartLeftMobile)
