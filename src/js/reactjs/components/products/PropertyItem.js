
import React, { useState, useEffect } from 'react';
function PropertyItem(props) {
	let {property, setSelected, propertyActived} = props

	let classname = propertyActived.includes(property.id.toString()) ? " border border-red-500 " : ""

	classname += " mr-2 text-sky-700 text-sm bg-sky-100 rounded px-2 py-1 cursor-pointer hover:text-sky-500"
	
	return(
		<span className={classname} onClick={() => setSelected(property.id)}>{property.name}</span>
	);
}

export default PropertyItem;