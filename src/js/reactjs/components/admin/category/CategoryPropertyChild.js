
import React, { useState, useEffect } from 'react';
function CategoryPropertyChild(props) {
	let {property, updateChild, deleteChild} = props

	const [name, setName] = useState('')
	const [sorted, setSorted] = useState('')
	const [showForm, setShowForm] = useState(false)
	
	useEffect(() => {
		setName(property.name)
		setSorted(property.sorted)
	},[])

	const update = (e) => {
		e.preventDefault();
		var formData = new FormData(e.target);
		formData.append('_method', 'PUT')
		axios.post(`${admin_path}/properties/${property.id}`, formData)
		.then((response) => {
			updateChild(response.data)
			setShowForm(false)
		})
		.catch((error) => {
			console.log("RRRR")
		})
	}

	const deleteItem = () => {
		let r = confirm("Xóa thuộc tính này?")
		if(r){
			deleteChild(property.id)
		}
	}


	return(
		<div className="pl-3">
			<div className="display-flex mb-3">
				<span className="flex-first">{property.name}</span>
				<div className="display-flex">
					<span className="text-small text-gray cursor mr-2" onClick={() => setShowForm(true)}>
						<i className="fa fa-edit mr-1"></i>
						Sửa
					</span>
					<span className="text-small text-danger cursor" onClick={() => deleteItem()}>
						<i className="fa fa-times mr-1"></i>
						Xóa
					</span>
				</div>
			</div>
			{showForm == true &&
			<div>
				<form onSubmit={(e) => update(e)} className="form-horizontal">
					<h4 className="text-large text-success">Sửa thuộc tính</h4>
					<input type="hidden" name="parent_id" value={property.parent_id}/>
							
					<div className="form-group">
					 	<label>Tên thuộc tính</label>
				        <div>
							<input type="text" 
								required
								className="form-control" 
								value={name}
								onChange={(e) => setName(e.target.value)}
								name="name" />
				        </div>								
					</div>
					
					<div className="form-group">
						<label>Thứ tự</label>
						<input type="number" 
							className="form-control" 
							value={sorted}
							onChange={(e) => setSorted(e.target.value)}
							name="sorted"/>
						
					</div>
					<div className="form-group">
						<button type="submit" className="btn btn-outline-success btn-sm">
							<i className="fa fa-save"></i>&nbsp; Lưu
						</button>	
						<span className="btn btn-outline-danger btn-sm ml-2" onClick={()=>setShowForm(false)}>Hủy</span>
					</div>
				</form>
			</div>
			}
		</div>	
	);
}

export default CategoryPropertyChild;