
import React, { useState, useEffect } from 'react';
import CategoryPropertyItem from './CategoryPropertyItem'
function CategoryProperty(props) {
	let {category_id} = props

	const [properties, setProperties] = useState([])
	const [error, setError] = useState(null)

	useEffect(() => {
		axios.get(`${admin_path}/properties/?category_id=${category_id}`)
		.then((response) => setProperties(response.data.properties))
	},[])

	const addProperty = (property) => {
		setProperties((prevProperties) => [...prevProperties, property])
	}

	const updateProperty = (pro) => {

		let ts = [];
		for (var i = 0; i < properties.length ; i++) {
			if(properties[i].id == pro.id){
				ts[i] = properties[i];
				ts[i].name = pro.name;
				ts[i].sorted = pro.sorted;										
			}
			else{
				ts[i] = properties[i]
			}
		}	
		setProperties(ts)
	
	}

	const removeProperty = (id) => {
		let ps = properties.filter(p => p.id != id)
		setProperties(ps)
	}

	const deleteProperty = (id) => {
		let r = confirm("Xóa thuộc tính này?")
		if(r){
			axios.delete(`${admin_path}/properties/${id}`)
			.then((response) => {
				removeProperty(id)
				showSuccess()
			})
			.catch((error) => {

			})
		}
	}

	const submitProperty = (e) => {
		e.preventDefault();
		var formData = new FormData(e.target);
		axios.post(`${admin_path}/properties`, formData)
		.then((response) => {
			addProperty(response.data)
			showSuccess();
		})
		.catch((error) => {

		})
	}

	return(
		<div className="row flex-justify-between mt-3">
			
			<div className="col-3">
				<form onSubmit={(e) => submitProperty(e)} className="form-horizontal">
					<h4 className="text-success">Thêm thuộc tính</h4>
					{error && 
						<div className="alert alert-danger bg-danger alert-block">  
							<div dangerouslySetInnerHTML={{__html: error}}></div>	
						</div>
					}
					<div className="form-group">
					 	<label>Tên thuộc tính</label>
				        <div>
				        	<input type="hidden" name="category_id" value={category_id} />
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
			<div className="col-8">
				<h4>Danh sách thuộc tính</h4>
				<div>
				{properties.map((p,i) => {
					return <CategoryPropertyItem 
						property={p} 
						key={i} 
						deleteProperty={(id) => deleteProperty(id)}
						updateProperty={(pro) => updateProperty(pro)} />
				})}
				</div>
			</div>
		</div>
	);
}

export default CategoryProperty;