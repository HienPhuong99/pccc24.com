import React, { Component, useState, useEffect } from 'react';
import { connect } from 'react-redux';
import CartItem from './CartItem';
import CartItemMobile from './CartItemMobile';
import { receiveCarts, updateCart, removeCart } from '../../action/cartAction';

function CartLeft(props) {

    const [winWidth,setWinWidth] = useState(window.innerWidth)

    useEffect(() => {
        onResize()
        return () => {
            window.removeEventListener('resize', resize)
        }
    })

    const onResize = () => {
        window.addEventListener('resize', resize)
    }

    const resize = (e) => {
        setWinWidth(e.target.outerWidth)
    }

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
			<div>
                {winWidth > 768 ?
                <div>
                    <div className="mt-5">
                        <table className="w-full" cellPadding="0" cellSpacing="0">
                            <thead>
                                <tr className="bg-slate-300">
                                    <th className="text-center p-2"> STT </th>
                                    <th className="text-center p-2">Sản phẩm</th>
                                    <th className="text-center p-2">Đơn giá</th>
                                    <th className="text-center p-2">Số lượng</th>                
                                    <th className="text-right p-2">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                {cartLists.map((product, index) =>{
                                    return <CartItem product={product} 
                                                    key={index} 
                                                    index={index + 1} 
                                                    removeCart={(id) => removeCartItem(id)}
                                                    updateQuantity={(params) => updateQuantity(params)} />
                                })}
                                <tr>
                                  <td colSpan="6" className="first text-right pt-4 pb-4">
                                    Tổng tiền: <b className="ml-3">{formatMoney(total)}đ</b>
                                  </td>
                                </tr>     
                            </tbody>
                        </table>
                    </div>
                    <div className="flex justify-end mt-3">
                        <a className="rounded bg-indigo-500 hover:bg-indigo-400 text-white hover:text-slate-100 py-2 px-4" href={routePath('checkout')}>Tiến hành đặt hàng</a>
                    </div>
                </div>
                :
                <div>
                    {cartLists.map((cart,i) => {
                        return <CartItemMobile 
                            product={cart} 
                            key={i} 
                            removeCart={(id) => removeCartItem(id)}
                            updateQuantity={(params) => updateQuantity(params)}/>
                    })}
                    <div className="mt-3 w-full">
                        <a className="flex items-center justify-center rounded bg-indigo-500 hover:bg-indigo-400 text-white hover:text-slate-100 py-2 px-4 w-full" href={routePath('checkout')}>Tiến hành đặt hàng</a>
                    </div>
                </div>
                }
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
)(CartLeft)
