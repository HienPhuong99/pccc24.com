
import React, { useState, useEffect } from 'react';
import CategoryPropertyChild from './CategoryPropertyChild'
function CategoryPropertyItem(props) {
	let {property, updateProperty, deleteProperty} = props

	const [name, setName] = useState('')
	const [sorted, setSorted] = useState('')
	const [showForm, setShowForm] = useState(false)
	const [childrens, setChildrens] = useState([])

	useEffect(() => {
		setName(property.name)
		setSorted(property.sorted)
		setChildrens(property.childrens ?? [])
	},[])

	const submitProperty = (e) => {
		e.preventDefault();
		var formData = new FormData(e.target);
		axios.post(`${admin_path}/properties`, formData)
		.then((response) => {
			addChildren(response.data)
			showSuccess()
		})
		.catch((error) => {

		})
	}

	const update = (e) => {
		e.preventDefault();
		var formData = new FormData(e.target);
		formData.append('_method', 'PUT')
		axios.post(`${admin_path}/properties/${property.id}`, formData)
		.then((response) => {
			updateProperty(response.data)
			showSuccess()
		})
		.catch((error) => {

		})
	}

	const deleteChild = (id) => {

		axios.delete(`${admin_path}/properties/${id}`)
		.then((response) => {
			removeProperty(id)
			showSuccess()
		})
		.catch((error) => {

		})
	}

	const addChildren = (property) => {
		setChildrens((prevChils) => [...prevChils, property])
	}

	const updateChild = (pro) => {

		let ts = [];
		for (var i = 0; i < childrens.length ; i++) {
			if(childrens[i].id == pro.id){
				ts[i] = childrens[i];
				ts[i].name = pro.name;
				ts[i].sorted = pro.sorted;	
				ts.parent_id = pro.parent_id									
			}
			else{
				ts[i] = childrens[i]
			}
		}	
		setChildrens(ts)
	
	}

	const removeProperty = (id) => {
		let ps = childrens.filter(p => p.id != id)
		setChildrens(ps)
	}

	return(
		<div className="border mb-3 p-2">
			<div className="row flex-justify-between">
				<div className="col-5">
					<div className="display-flex mb-3 text-medium">
						<b className="flex-first">{property.name}</b>
						<span className="cursor text-success mr-2" onClick={() => setShowForm(true)}>
							<i className="fa fa-edit mr-1"></i>
							Sửa
						</span>
						<span className="cursor text-danger" onClick={() => deleteProperty(property.id)}>
							<i className="fa fa-times mr-1"></i>
							Xóa
						</span>
					</div>
					{showForm == true &&
					<div className="mb-3">
						<form onSubmit={(e) => update(e)} className="form-horizontal">
							<h4 className="text-large text-success">Sửa thuộc tính</h4>
							<div className="form-group">
							 	<label >Tên thuộc tính</label>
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
									<i className="bx bx-save"></i>Lưu
								</button>	
								<span className="btn btn-outline-danger btn-sm ml-2" onClick={()=>setShowForm(false)}>Hủy</span>
							</div>
						</form>
					</div>
					}

					{childrens.map((child, j) => {
						return <CategoryPropertyChild 
							property={child} 
							updateChild={(c) => updateChild(c)}
							deleteChild={(id) => deleteChild(id)}
							key={j}/>
					})}
				</div>	
				<div className="col-5">
					<form onSubmit={(e) => submitProperty(e)} className="form-horizontal">
						<h4 className="text-large text-success">Thêm thuộc tính con</h4>
						
						<div className="form-group">
						 	<label >Tên thuộc tính</label>
					        <div>
					        	<input type="hidden" name="parent_id" value={property.id}/>
					        	<input type="hidden" name="category_id" value={property.category_id} />
								<input type="text" required className="form-control" name="name"/>
					        </div>								
						</div>
						
						<div className="form-group">
							<label>Thứ tự</label>
							<input type="number" className="form-control" name="sorted"/>
							
						</div>
						<div className="form-group">
							<button type="submit" className="btn btn-outline-success btn-sm">
								<i className="bx bx-save"></i>Lưu
							</button>	
						</div>
					</form>
				</div>
			</div>
		</div>
	);
}

export default CategoryPropertyItem;