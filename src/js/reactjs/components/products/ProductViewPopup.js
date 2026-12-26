import React, {useState, useEffect} from 'react';
import { createRoot, unmountComponentAtNode} from 'react-dom/client';

function ProductViewPopup(props){
  let {product_id} = props;
  const [id, setId] = useState(null)
  const [product, setProduct] = useState(null);
  const [quantity, setQuantity] = useState(1);

  useEffect(() => {
    setId(product_id)
  },[])

  useEffect(() => {
    if(id)
      fetchProduct(id);

  },[id])

  useEffect(() => {
    $('#modal-default-view').on('hidden.bs.modal', function () {
      let containerViewProduct = document.getElementById('dialogViewProduct');
      unmountComponentAtNode(containerViewProduct)
    })
  })
    

  useEffect(() => {   
    var owl = $('.pp-carousel');
    owl.owlCarousel({
      items: 1,
      loop: false,
      nav: true,
      dots: true,
      margin: 10,  
      responsiveClass: true,      
      autoplay: true,
      autoplayTimeout: 5000,
      autoplayHoverPause: true,
    });            
  },[product])

  useEffect(() => {
    $("#modal-default-view").modal('show')
  },[product])

  const closeBox = () => {
    $("#modal-default-view").modal('hide');
  }

 	const fetchProduct = (productId) => {  
  	axios.get(`/v1/products/${productId}`)
          .then((response) => setProduct(response.data))
  }

  const setData = (data) => {  	
  	setProduct(data.product)
  }

  const imagePath = (imageFile) => {
  	return `/uploads/products/${imageFile}`
  }

  const changeQuantity = (e) => {
    let new_quantity = parseInt(e.target.value);
    setQuantity(new_quantity)
    props.updateQuantity({product_id: product.id, quantity: new_quantity})  
  }

  const upQuantity = (e) => {
    let new_quantity = quantity + 1
    setQuantity(new_quantity)
  }

  const downQuantity = (e) => {   
    let new_quantity = (quantity == 1) ? 1 : (quantity - 1)
    setQuantity(new_quantity)
    
  }

  const submitCart = (e) => {
    e.preventDefault()
    var action = $(e.target).attr('action');
    var formData = new FormData(e.target);    
    axios.post(action, formData)
    .then((response) => showSuccess(response));
  }

  const showSuccess = (response) => {
    $('.countCart').html(response.data.count)
    let conf = {            
      title: "Thông báo",
      body: 'Thành công',
    };

    CustomAlert(conf);  
  }

  if(product){
    let { price } = product     

    return (
        	<div className="modal fade modal-default-view" id="modal-default-view">
  				  <div className="modal-dialog modal-popup">
  				    <div className="modal-content">				      
  				      <div className="modal-body">			      		
  					      <div className="product-item-view">
                    <span className="fa fa-times" onClick={() => closeBox()}></span>
                    {product.product_images.length > 0 ?
  					          <div className="product-item-view-img pp-carousel owl-carousel owl-theme owl-has-dot">
                        <img src={imagePath(product.imageFile)}/>  
                        {product.product_images.map((image, index) => {
                          return <img src={imagePath(image.imageFile)} key={index}/>
                        })}   
                      </div>
                      :
                      <div className="product-item-view-img">
                        <img src={imagePath(product.imageFile)}/>  
                      </div>
                    } 
                    <div className="product-item-view-content">
                      <h2 className="text-title">{product.name}</h2>
                      <p className="text-danger">   
                        {product.price ?                    
                        <span className="price">{formatMoney(product.price, 0)}đ</span>
                        : <span>Liên hệ</span>
                        }
                      </p>
                      <div className="product-code-brand mt-2">
                        <form action="/v1/carts/" method="POST" onSubmit={(e) => submitCart(e)}>
                          <input type="hidden" name="product_id" value={product.id} />  
                          <div className="product-add-cart">
                            <div className="quantity-box">
                              <input type="button" value="-" onClick={(e) => downQuantity(e)} className="qty-btn" />
                              <input type="text" name="quantity" value={quantity} onChange={(e) => changeQuantity(e)} min="1" className="quantity quantity-selector" />
                              <input type="button" value="+" onClick={(e) => upQuantity(e)} className="qty-btn" />
                            </div> 
                            <div className="box-add-cart-mobile">
                              <button className="btn-add-cart btn-user" type="submit">
                                <i className="fa fa-shopping-cart"></i>&nbsp;Thêm vào giỏ hàng
                              </button> 
                            </div>                   
                          </div>                          
                        </form>

                        <div className="content-popup body-content custom-scroll-bar">
                          <div dangerouslySetInnerHTML={{__html: product.content}} />
                        </div>
                        <div className="mt-3 text-center">                        
                          <a className="link-decoration" href={"/products/" + product.slug } >Xem chi tiết sản phẩm </a><i className="fa fa-angle-double-right"></i>
                        </div>
                      </div>
                    </div>
  							  </div>
  						  </div>				      
  				    </div>				    
  				  </div>
  				</div>
      );
    }else{
      return (
        <div className="wating">Loading...</div>
      )
    }
  
}


$( document ).ready(function(){ 
  $(".view-info").click(function(event) {    
    let product_id = $(event.target).data('id');
    let containerViewProduct = document.getElementById('dialogViewProduct');
    if(containerViewProduct){      
      const r = createRoot(containerViewProduct)
      r.render(<ProductViewPopup product_id={product_id}/>);
    }
  });
})