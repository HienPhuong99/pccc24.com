
import React, { useState, useEffect } from 'react';

function ProductProperty(props) {
	let {product_id, category_id} = props

    const [productProperties, setProductProperties] = useState([])
    const [properties, setProperties] = useState([])

    useEffect(() => {
        axios.get(`${admin_path}/product-properties?product_id=${product_id}`)
		.then((response) => setProductProperties(response.data.product_properties))
    
        axios.get(`${admin_path}/properties?category_id=${category_id}`)
		.then((response) => setProperties(response.data.properties))
    
    },[])

    const checkPropertyChecked = (id) => {
        let p = productProperties.find(p => p.property_id == id)
        if(p) return true
        else return false
    }

    const handleChanged = (id) => {
        let data = new FormData()
        data.append('product_id', product_id)
        data.append('property_id', id)
        axios.post(`${admin_path}/product-properties`, data)
        .then((response) => {
            setProductProperties(prev => {
                let p = prev.find(p => p.property_id == id)
                if(p){
                    return prev.filter(p=>p.property_id != id)
                }
                else{
                    return [...prev, response.data.product_property]
                }
            })
        })
    }
    if(properties.length > 0){
        return (
        <div>
            <label>Thuộc tính sản phẩm</label>
            {properties.map((property, index) => {
                return <div key={index} className='mb-3'>
                    <div className="mb-2">{property.name}</div>
                    <div className="pl-4">
                        {property.childrens.map((child, k) => {
                            return <div key={k} className='flex items-center gap-2 mb-2 item-property'>
                                <input id={`item-property-${child.id}`} type="checkbox" value={child.id} checked={checkPropertyChecked(child.id)} onChange={() => handleChanged(child.id)}/>
                                <label htmlFor={`item-property-${child.id}`} className='flex items-center gap-2 mb-0'>
                                    {child.name}
                                </label>
                            </div>
                        })}
                    </div>
                </div>
            })}
        </div>
    )}
    else{
        return <></>
    }

}
export default ProductProperty