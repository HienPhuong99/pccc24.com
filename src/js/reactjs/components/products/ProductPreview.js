import React, {useState, useEffect} from 'react';
import Icon from '@/reactjs/widgets/Icon'
function ProductPreview({product}){

	const [quantity, setQuantity] = useState(1)

	const changeQuantity = (e) => {
		setQuantity(e.target.value)
	
	}

	const upQuantity= (e) => {
		setQuantity(prevQuantity => prevQuantity + 1)
	}

	const downQuantity = (e) => {
		setQuantity(quantity == 1 ? 1 : quantity - 1)
	}
	
	const addCartPreview = () => {
		window.addCart(product.id, quantity)
	}
	return (
		<React.Fragment>
			<span onClick={() => closePreview()} className="rounded-full border bg-slate-100 cursor-pointer hover:text-white hover:bg-amber-200 flex items-center justify-center p-2 absolute -top-5 -right-5 z-20">
                <Icon name="close" className="w-4 h-4"/>

            </span>
			<div className="p-5 max-h-full ">
				<div className="grid grid-cols-4 max-h-full">
					<div className="col-span-2 max-h-full">
						<div className='w-full flex items-center justify-center h-full pr-4'>
							<img className="preview-image" src={imagePath(product.image_url)} />
						</div>
					</div>
					<div className="col-span-2">
						<h1 className="text-xl">
							<a href={routePath('products.show', {slug: product.slug, id: product
								.id})}>
								{product.name}
							</a>

						</h1>

						<div className="text-slate-400 mt-2 flex gap-4">
							{product.product_code && 
								<div>
									<span className="mr-1">Mã sản phẩm:</span>
									<span className="text-base text-slate-900">{product.product_code}</span>
								</div>
							}
							{product.origin && 
								<div>
									<span className="mr-1">Xuất xứ:</span>
									<span className="text-base text-slate-900">{product.origin}</span>
								</div>
							}
						</div>

						<div className="flex mt-3">
							<span className="text-amber-600 text-lg py-2">
								{priceProduct(product.price)}
							</span>
						</div>

						<div className="custom-scroll-bar overflow-auto content-preview mt-4">
							<div dangerouslySetInnerHTML={{__html: product.content}}></div>
						</div>
					</div>
				</div>
			</div>
		</React.Fragment>
	)
}

export default ProductPreview;