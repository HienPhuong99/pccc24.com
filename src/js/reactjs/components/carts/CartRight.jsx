import React, { Component, useState, useEffect } from 'react';
import { connect } from 'react-redux';
function CartRight(props){
    let {user, cartLists} = props;
 
    const [name, setName] = useState('')
    const [phone, setPhone] = useState('')
    const [email, setEmail] = useState('')

    useEffect(() => {
        if(user != '' && user != null){
            setName(user.name)
            setEmail(user.email)
            setPhone(user.phone)
        }
    }, [])

    const submitCart = (e) => {
        e.preventDefault();
        let formData = new FormData(e.target);
        axios.post('/v1/orders', formData)
            .then((response) => {
                let conf = {
                    title: false,
                    body: response.data.message,
                    btn_yes: false,
                    classname: 'popup-alert'
                }
                CustomAlert(conf, (confirm, element) => {
                    window.location.href = response.data.redirect;
                })
            })
            .catch((error) => {  
                let conf = {            
                  title: "Thông báo",
                  body: "Hệ thống đang gặp sự cố, vui lòng thử lại sau!",
                  danger: true,
                };

                CustomAlert(conf);    
            }); 
    }

	return(
        <React.Fragment>
        {cartLists.length > 0 ?
		<div className="customer-info p-3">

            <h3 className="m-0 mb-3">Thông tin khách hàng</h3> 
            <form onSubmit={(e) => submitCart(e)}>
                <div className="form-group">
                    <label>Họ tên <sup className="text-danger">*</sup></label>
                    <input name="order[name]" required className="form-control" value={name} onChange={(e) => setName(e.target.value)}/>
                </div>
                <div className="form-group">
                    <label>Điện thoại <sup className="text-danger">*</sup></label>
                    <input name="order[phone]" required className="form-control" value={phone} onChange={(e) => setPhone(e.target.value)}/>
                </div>
                <div className="form-group">
                    <label>Email</label>
                    <input name="order[email]" className="form-control" value={email} onChange={(e) => setEmail(e.target.value)}/>
                </div>
                <div className="form-group">
                    <label>Địa chỉ</label>
                    <input name="order[address]" className="form-control"/>
                </div>
                <div className="form-group">
                    <label>Nội dung</label>
                    <input name="order[content]" className="form-control"/>
                </div>
                <div className="form-group">
                    <button type="submit" className="btn btn-primary">Đặt hàng</button>
                </div>
            </form>

        </div>
        :
        <div></div>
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
)(CartRight)