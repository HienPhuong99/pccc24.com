import React, { useState, useEffect } from 'react';
import { createRoot } from 'react-dom/client';
function AdApp(props){
	
    let {position} = props
    const [ads, setAds] = useState([])

    useEffect(() => {
        axios.get(`/v1/ads/position?position=${position}`)
        .then((resopnse) => {
            setAds(resopnse.data.ads)
        })
    }, [])

    if(ads.length > 0){
	return(
		<div className="banner-container mt-5 mb-4">
            {ads.map((ad, index) => {
                return <a className='relative' target='_blank' href={ad.url} key={index}>
                    <img src={"/uploads/ads/"+ad.imageFile}/>
                    <div className='ad-info'><h3>{ad.name}</h3></div>
                </a>
            })}
        </div>
	);
    }else{
        return <></>
    }
}

$( document ).ready(function(){	
	$('.BannerApp').each(function(index, element){			
		let props = JSON.parse(element.dataset.props);
        const r = createRoot(element)
		r.render(<AdApp {...props}/>);				
	});
});
