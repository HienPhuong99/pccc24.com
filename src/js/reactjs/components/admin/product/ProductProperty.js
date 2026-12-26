
import React, { useState, useEffect } from 'react';
import ProductPropertyItem from './PropertyItem';
function ProductProperty(props) {
	let {product_id} = props

    const [productProperties, setProductProperties] = useState([])
  
    useEffect(() => {
        fetchData()
    },[])

    const fetchData = () => {
        axios.get(`${admin_path}/product-properties?product_id=${product_id}`)
		.then((response) => setProductProperties(response.data.product_properties))
    }

    const handleSubmit = (e) => {
        e.preventDefault()
        let data = new FormData(e.target)
        data.append('product_id', product_id)
        axios.post(`${admin_path}/product-properties`, data)
        .then((response) => {
            setProductProperties(prev => {
                return [...prev, response.data.product_property]
            })
        })
    }

    const handleDelete = (id) => {
        axios.delete(`${admin_path}/product-properties/${id}`)
        .then((response) => {
            setProductProperties(prev => {
                return prev.filter(p=>p.id !=id)
            })
        })
    }
    
    return (
        <div>
            <label>Thuộc tính sản phẩm</label>
            {productProperties.map((property, index) => {
                return <ProductPropertyItem 
                    property={property} 
                    key={index} 
                    onReload={fetchData} 
                    onDelete={handleDelete}/>
            })}
            <div>
                <div><b>Thêm mới</b></div>
                <form onSubmit={handleSubmit}>
                    <input type='text' name="name" placeholder='Tên thuộc tính'/>
                    <input type='text' name="content" placeholder='Giá trị thuộc tính'/>
                    <button type='submit' className='btn btn-primary btn-sm'>Lưu</button>
                    
                </form>
            </div>
        </div>
    )
}
export default ProductProperty