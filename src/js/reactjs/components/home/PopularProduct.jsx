import React, {useState, useEffect} from 'react';
import {createRoot} from 'react-dom/client';
import ProductPopupSlider from './ProductPopupSlider'
function ProductPopup(props){

    const [products, setProducts] = useState([]);
    const [categories, setCategories] = useState([])
    const [fproduct, setFProduct] = useState(null)

    const [winWidth, setWinWidth] = useState(window.innerWidth)
    const minDefault = 992
    useEffect(() => {
        fetchProduct();
    },[])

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

    const fetchProduct = () => {  
      	axios.get(`/v1/products/popular`)
        .then((response) => {
            if(response.data.products.length > 0){
              if(winWidth > minDefault){
                let f = response.data.products.shift()
                setFProduct(f)
                setProducts(response.data.products)
              }else{
                setProducts(response.data.products)
              }
            }
            setCategories(response.data.categories)
        })
    }

    let newProducts = makeArraySlider(products, 2)

    return (
      	<div className="row-hot">
            {winWidth > minDefault &&
                <div className="left-row-hot">
                 {fproduct &&
                  <div className="border-2 border-indigo-500 p-4 mr-5 h-full bg-white">
                    <a href={ routePath('products.show', {'slug': fproduct.slug, 'id': fproduct.id })}>
                      <img src={imagePath(fproduct.imageFile, 'products')}/>
                    </a>
                    <div className="text-center grid gap-1">
                      <a href={ routePath('products.show', {'slug': fproduct.slug, 'id': fproduct.id })}>
                        {fproduct.name}
                      </a>
                      
                      <span className="text-lg text-amber-600">
                        {priceProduct(fproduct.price)}
                      </span>
                    </div>
                    <div className="mt-5">
                      <div className="flex gap-3 items-center justify-center">
                        <span onClick={() => previewProduct(fproduct.id) } className="rounded p-2 bg-violet-500 shadow cursor-pointer text-white hover:bg-violet-300">
                          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="1.5" stroke="currentColor" className="w-4 h-4">
                            <path strokeLinecap="round" strokeLinejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path strokeLinecap="round" strokeLinejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                          </svg>
                        </span>
                        <span onClick={() => addCart(fproduct.id) } className="rounded p-2 bg-violet-500 shadow cursor-pointer text-white hover:bg-violet-300">
                          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="1.5" stroke="currentColor" className="w-4 h-4">
                            <path strokeLinecap="round" strokeLinejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                          </svg>

                        </span>
                      </div>
                    </div>
                  </div>
                  }
                </div>
            }
            <div className="right-row-hot">
                <div>
                  <div className="border-tab"></div>
                  <div className="flex justify-between items-center">
                    <div>
                      <label className="popular-label">
                        <span className="text">
                          Sản phẩm nổi bật
                        </span>
                      </label>
                    </div>
                    {winWidth > minDefault ?
                        <div>
                          <ul className="flex gap-3 mr-20">
                            {categories.map((ct, index) => {
                                return <li key={index}>
                                  <a href={ routePath('categories.show', {'slug': ct.slug})} className="text-sm">
                                {ct.name}
                              </a></li>
                            })}
                          </ul>
                        </div>
                        :
                        <div></div>
                    }
                  </div>
                  <div className="w-full">
                    <ProductPopupSlider products={newProducts}/>
                  </div>
              </div>
            </div>
            
      </div>
    );
  
}


$( document ).ready(function(){ 

    let containerPopularProduct = document.getElementById('ProductPopular');
    if(containerPopularProduct){      
      const r = createRoot(containerPopularProduct);
      
      r.render(<ProductPopup/>);
      
    }
})