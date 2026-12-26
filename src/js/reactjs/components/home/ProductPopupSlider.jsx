import React, {useState, useEffect} from 'react';

function ProductPopupSlider({products}){

	useEffect(() => {
		var owl = $('.pp-carousel');
		owl.trigger('destroy.owl.carousel');
	}, [products])

	useEffect(() => {   
	    var owl = $('.pp-carousel');
	    owl.owlCarousel({
	      items: 4,
	      loop: false,
	      nav: true,
	      dots: false,
	      margin: 15,  
	      responsiveClass: true,      
	      autoplay: false,
	      autoplayTimeout: 5000,
	      autoplayHoverPause: true,
	      responsive: {
	      	  0:{
              	items:1,
	          },
	          200:{
	            items:1,
	          },
	          300:{
	            items:2,
	          },         
	          400:{
	          	
	            items:2,
	          },
	          540:{
	          	
	            items:2,
	          },	
	          680:{
	            items:3,
	          },	
	          890:{
	            items:3,
	          },
	          1000:{
	            items:4,
	          }
	      	}
	    });            
  	})

	return(
		<div className="pp-carousel owl-carousel owl-theme owl-has-dot mt-3">
		{products.map((pl,i) => {
                return <div key={i} className="grid gap-3">
                    {pl.map((p,k) => {
                        return<div key={k} className="relative rounded pt-2 h-56 bg-white shadow itemProduct">
                            <a className="w-full" href={ routePath('products.show', {'slug': p.slug, 'id': p.id })}>
                            	<div className="h-32 w-32 mx-auto">
                            		<img src={imagePath(p.imageFile, 'products', 'thumbs')} alt={p.name}/>
                            	</div>
                            	<div className="grid gap-1 text-center px-2 mt-1">
                            		<span className="limit-line limit-line-2 h-12 text-base-s">{p.name}</span>
                            		<span className="text-base text-amber-600">
					                    {priceProduct(p.price)}
					                </span>
				                </div>
                            </a>
                            <div className="absolute z-10 previewProduct">
                    			<div className="flex gap-3 items-center justify-center">
                    				<span onClick={() => previewProduct(p.id) } className="rounded p-2 bg-violet-500 shadow cursor-pointer text-white hover:bg-violet-300">
	                    				<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="1.5" stroke="currentColor" className="w-4 h-4">
										  <path strokeLinecap="round" strokeLinejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
										  <path strokeLinecap="round" strokeLinejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
										</svg>
									</span>
									<span onClick={() => addCart(p.id) } className="rounded p-2 bg-violet-500 shadow cursor-pointer text-white hover:bg-violet-300">
										<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="1.5" stroke="currentColor" className="w-4 h-4">
										  <path strokeLinecap="round" strokeLinejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
										</svg>
									</span>
                    			</div>
                    		</div>
                        </div>
                    })}
                </div>
            })}
        </div>
	)
}

export default ProductPopupSlider