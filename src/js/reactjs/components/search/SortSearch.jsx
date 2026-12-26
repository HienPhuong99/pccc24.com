import React, { useState, useEffect } from 'react';
import { createRoot } from 'react-dom/client';
import Icon from '@/reactjs/widgets/Icon';
function SortSearch(props){

	let { sorted } = props;
	const [showBox, setShowBox] = useState(false);
	const [sort, setSort] = useState(sorted);

	

	const sortedLists = [
		{
			id: 5,
			name: "Mặc định",
		},
		{
			id: 1,
			name: "A -> Z",
		},
		{
			id: 2,
			name: "Z -> A",
		},
		{
			id: 3,
			name: "Giá tăng dần",
		},
		{
			id: 4,
			name: "Giá giảm dần",
		},
		
	];

	const changeSorted = (_sort) => {
		setSort(_sort)
		var _href = replaceUrlParam('sorted', _sort );
    	_href = removeUrlParam("page", _href);
    	window.location.href = _href; 
	}
	
	let currentSelected = sortedLists.find(s => s.id == sort)

	return (
		<div className="relative">
			<button type="button" aria-label={`Sắp xếp theo: ${currentSelected ? currentSelected.name : 'Mặc định'}`} aria-expanded={showBox} className="flex gap-2 cursor-pointer items-center justify-between" onClick={() => setShowBox(!showBox)}>
				<span className="sm:block xs-s:hidden">Sắp xếp theo:</span>
				<span className="sm:block xs-s:hidden">{currentSelected ? currentSelected.name : "Mặc định"}</span>
				<Icon name="filter" className="sm:h-5 sm:w-5 xs-s:h-6 xs-s:w-6"/>
			</button>
			{showBox &&
				<div className="absolute right-0 z-20 top-8">
					<div className="relative p-3 w-36 z-20 bg-white rounded shadow">
					{sortedLists.map((_sort, index) => {
						return <button type="button" onClick={() => changeSorted(_sort.id)} key={index} className="block w-full text-left py-1 cursor-pointer hover:text-sky-500">
							{_sort.name}
		                </button>
					})}				
					</div>	
					<div onClick={() => setShowBox(false)} className="fixed inset-0 bg-black opacity-0 z-10"></div>
				</div>		
			}
		</div>
	);
}

$( document ).ready(function(){	
	const sortSearchContainer = document.querySelector('.SortSearch');
	if (sortSearchContainer){
		let props = JSON.parse(sortSearchContainer.dataset.props);
		const r = createRoot(sortSearchContainer)
		r.render(<SortSearch {...props}/>);
	}
});
