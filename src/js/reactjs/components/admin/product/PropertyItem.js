
import React, { useState, useEffect } from 'react';

function ProductPropertyItem(props) {
	let {property, onReload, onDelete} = props
    const [showForm, setShowForm] = useState(false)
    const [state, setState] = useState({
        name: '',
        content: ''
    })

    useEffect(() => {
        setState({
            name: property.name,
            content: property.content
        })
    }, [property])

    const handleSave = (e) => {
        e.preventDefault()
        let data = new FormData(e.target)
        data.append('_method', 'PUT')
        data.append('product_id', property.product_id)
        axios.post(`${admin_path}/product-properties/${property.id}`, data)
        .then((response) => {
            onReload()
            setShowForm(false)
        })
    }

    const handleChangeInput = (e) => {
        setState(prev => ({...prev, [e.target.name]: e.target.value}))
    }

    const handleDelete = () => {
        onDelete(property.id)
    }
    
    return (
        <div className='mb-3'>
        {showForm == true ?
            <div>
                <form onSubmit={handleSave}>
                    <input type='text' name="name" value={state.name} onChange={e=>handleChangeInput(e)}/>
                    <input type='text' name="content" value={state.content} onChange={e=>handleChangeInput(e)}/>
                    <button type='submit' className='btn btn-primary btn-sm'>Lưu</button>
                    <span onClick={()=>setShowForm(false)} className='btn btn-danger btn-sm'>Hủy</span>
                </form>
            </div>
            :
            <div className="mb-2">
                <span className='text-gray'>{property.name}:</span>
                <span className="pl-4">
                    {property.content}
                </span>
                <span onClick={() => setShowForm(true)} className='ml-2 text-blue cursor'>
                    Sửa
                </span>
                <span onClick={() => handleDelete()} className='ml-2 text-danger cursor'>Xóa</span>
            </div>
        }
        </div>
    )
}
export default ProductPropertyItem