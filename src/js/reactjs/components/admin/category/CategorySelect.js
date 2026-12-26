import React, { useState, useEffect } from 'react';
import { createRoot } from 'react-dom/client';

function CategorySelect(props){
	
	let {category_id} = props
    const [categoryId, setCategoryId] = useState('')
    const [parentId, setParentId] = useState('')
	const [categories, setCategories] = useState([])
    const [categories1, setCategories1] = useState([])
	const [categories2, setCategories2] = useState([])

	useEffect(() => {
        axios.get('/v1/categories')
        .then((response) => {
            setCategories(response.data.categories);	
            let cat1 = response.data.categories.filter((c) => c.parent_id == null);
	        setCategories1(cat1)
        })
    }, [])

    useEffect(() => {
        if(categories1.length>0 && category_id){
            let ct = categories.find(c => c.id == category_id)
            if(ct.parent_id == null){
                setParentId(category_id)
            }else{
                setCategoryId(category_id)
                setParentId(ct.parent_id)
                let cts = categories.filter((c) => c.parent_id == ct.parent_id);
                setCategories2(cts)
            }
        }
    }, [categories1, category_id])

	const selectCategory = (category) => {
		let parents = categories.filter((c) => c.parent_id == category.id);
		if(category.parent_id == null){
			setCategories2(parents);
		}
        if(parents.length > 0 && category.parent_id == null){
            setCategoryId('')
        }else{
            setCategoryId(category.id)
        }
	}

	const changeCategory = (e, level) => {
		//selectCategoryChange(e.target.value, level);
	}

    return (
        <div className="row mt-2">	
            
            <div className="col-4">		
                <select value={parentId} required={true}  name="parent_id" size="10" className="w-full" onChange={(e)=>changeCategory(e, 1)}>
                    
                    {categories1 && categories1.map((c, i) => {
                        return <option key={i} value={c.id} 
                                    
                                        onClick={()=>selectCategory(c)}>{c.name}</option>
                    })}
                </select>
            </div>
            {categories2.length > 0 &&
            <div className="col-4">		
                <select value={categoryId} name="category_children_id" onChange={()=>{}} required={true} size="10"  className="w-full">
                    
                    {categories2 && categories2.map((c2, j) => {
                        return <option key={j} value={c2.id} 
                        
                                        onClick={()=>selectCategory(c2)}>{c2.name}</option>
                    })}
                </select>
            </div>
            }
        </div>
    );
}

$( document ).ready(function(){	
	const categorySelectContainer = document.querySelector('#category-select-dropdown');
	if (categorySelectContainer){
		let props = JSON.parse(categorySelectContainer.dataset.props);
		
        const root = createRoot(categorySelectContainer);
        root.render(<CategorySelect {...props} />);
    }
});