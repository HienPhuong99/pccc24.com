import React from 'react';
import Icon from '@/reactjs/widgets/Icon'
function ProductPreview({product}){
	return (
		<React.Fragment>
			<button type="button" aria-label="Đóng" onClick={() => closePreview()} className="rounded-full border bg-slate-100 cursor-pointer hover:text-white hover:bg-amber-200 flex items-center justify-center p-2 absolute -top-5 -right-5 z-20">
                <Icon name="close" className="w-4 h-4"/>
            </button>
			<div className="p-5 max-h-full ">
				<div className="grid grid-cols-4 max-h-full">
					<div className="col-span-2 max-h-full">
						<div className='w-full flex items-center justify-center h-full pr-4'>
							<img className="preview-image" src={imagePath(product.image_url)} alt={product.name} />
						</div>
					</div>
					<div className="col-span-2">
						<h2 className="text-xl">
							<a href={routePath('products.show', {slug: product.slug, id: product
								.id})}>
								{product.name}
							</a>

						</h2>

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