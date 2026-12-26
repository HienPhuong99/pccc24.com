
import React, { useState, useEffect } from 'react';

function ProductPolicyProduct(props) {
	let {product_id} = props

    const [productPolicies, setProductPolicies] = useState([])
    const [productPolicyProducts, setProductPolicyProducts] = useState([])

    useEffect(() => {
        axios.get(`/admin/product-policies`)
		.then((response) => setProductPolicies(response.data.product_policies))
    
        axios.get(`/admin/product-policy-products?product_id=${product_id}`)
		.then((response) => setProductPolicyProducts(response.data.product_policy_products))
    
    },[])

    const checkPolicyChecked = (id) => {
        let p = productPolicyProducts.find(p => p.product_policy_id == id)
        if(p) return true
        else return false
    }

    const handleChanged = (id) => {
        let data = new FormData()
        data.append('product_id', product_id)
        data.append('product_policy_id', id)
        axios.post(`/admin/product-policy-products`, data)
        .then((response) => {
            setProductPolicyProducts(prev => {
                let p = prev.find(p => p.product_policy_id == id)
                if(p){
                    return prev.filter(p=>p.product_policy_id != id)
                }
                else{
                    return [...prev, response.data.product_policy_product]
                }
            })
        })
    }

    return(
        <div>
            {productPolicies.map((policy, index) => {
                return <div key={index} className='mb-3'>
                    <div className='flex items-center gap-2 item-policy'>
                        <input id={`item-policy-${policy.id}`} type="checkbox" value={policy.id} checked={checkPolicyChecked(policy.id)} onChange={() => handleChanged(policy.id)}/>
                        <label htmlFor={`item-policy-${policy.id}`} className='flex items-center gap-2 mb-0'>
                            <img src={imagePath(policy.image_url)} style={{ width: 30, height: 30 }}/>
                            <div dangerouslySetInnerHTML={{ __html: policy.content }}></div>
                        </label>
                    </div>
                </div>
            })}
        </div>
    )
}
export default ProductPolicyProduct