import React, {useState, useEffect} from 'react';
import {createRoot} from 'react-dom/client';
import PropertyItem from './PropertyItem';
function ProductFilter(props){
  let {category_properties} = props;

  const [propertyActived, setPropertyActived] = useState([])


  useEffect(() => {
    let ids = getUrlVars()['propertyId'] ?? null;
    if(ids != null){
      ids = ids.includes('%2C') ? ids.split('%2C') : ids.split(',');
      setPropertyActived(ids)
    }
  }, [])

  const setSelected = (id) => {
    id = id.toString();
    if(propertyActived.includes(id)){
      let pa = propertyActived.filter(p => p != id)
      setPropertyActived(pa)
    }
    else{
      setPropertyActived((prevProperty) => [...prevProperty, id])
    }
  }

  const applyFilterThis = () => {
    window.applyFilter(propertyActived)
  }

  const clearFilter = () => {
    let _href = window.location.href;
    _href = window.removeUrlParam('propertyId', _href);
    window.location.href = _href
  }


  return (
      <React.Fragment>
      	<ul className="display-grid">
          {category_properties.map((property, index) => {
            return property.childrens.length > 0 ?(
             <li key={index} className="display-grid mb-2">
              <span className="mr-2">{property.name}:</span>
              <div className="flex flex-wrap mt-3">
                {property.childrens.map((children, k ) => {
                  
                  return <PropertyItem key={k} 
                          property={children} 
                          propertyActived={propertyActived} 
                          setSelected={(id) => setSelected(id)} />
                  
                })}
              </div>
            </li>
            )
            :
            <React.Fragment key={index}></React.Fragment>
            
          })}
        </ul>
        <div className="mt-4">
          {propertyActived.length > 0 ?
            <React.Fragment>
          <button className="border rounded px-2 cursor-pointer hover:border-slate-700 mr-3" onClick={() => applyFilterThis()}>Áp dụng</button>
          
          <button className="border border-red-500 rounded px-2 cursor-pointer hover:border-red-200 hover:bg-red-200" onClick={() => clearFilter()}>Xóa bộ lọc</button>
          </React.Fragment>
          :
          <button disabled className="border rounded px-2 cursor-pointer hover:border-slate-700">Áp dụng</button>
          }
        </div>
      </React.Fragment>
    );
}


$( document ).ready(function(){ 
  let containerFilterProduct = document.getElementById('filterProduct');
  if(containerFilterProduct){      
    let props = JSON.parse(containerFilterProduct.dataset.props)
    const r = createRoot(containerFilterProduct);
    
    r.render(<ProductFilter {...props}/>);
    
  }
})