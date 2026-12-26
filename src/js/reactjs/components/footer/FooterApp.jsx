import React, {useState, useEffect} from 'react';
import {render} from 'react-dom';
function FooterApp(props){

    const [pages, setPages] = useState([]);
    const [setting, setSetting] = useState(null)

    useEffect(() => {
        fetchData();
    },[])


    const fetchData = () => {  
      	axios.get(`/v1/footer`)
        .then((response) => {
            setPages(response.data.pages)
            setSetting(response.data.setting)
        })
    }

    return (
      	<div className="my-10">
          <div className="container-fluid mx-auto">
            <div className="grid md:grid-cols-9 xs-s:grid-cols-1">
              <div className="col-span-3">
                <div className="leading-6 footerInfo pr-3" dangerouslySetInnerHTML={{__html: setting ? setting.siteFooter : ""}}/>
              </div>
              {pages.map((page, index) => {
                return <div key={index} className="col-span-2 md:px-2 md:mt-0 xs-s:mt-6">
                  <div className="md:mb-5 xs-s:mb-3 text-lg uppercase text-slate-200">{page.name}</div>
                  <ul>
                    {page.pages.map((p,i) => {
                      return <li key={i} className="mb-2">
                        <a className="text-slate-300" href={p.url ?? routePath('pages.show', {'slug': p.slug, 'id': p.id})}>
                          {p.name}
                        </a>
                      </li>
                    })}
                  </ul>
                </div>
              })} 
              
             
              <div className="col-span-2 md:pl-2 md:mt-0 xs-s:mt-6">
                <div className="md:mb-5 xs-s:mb-3 text-lg uppercase text-slate-200">Liên kết</div>
                <div className="flex gap-3">
                  <svg viewBox="0 0 512 512" className="h-8 w-8" xmlns="http://www.w3.org/2000/svg"><rect fill="#1877f2" width="512" height="512" rx="15%"/><path d="m355.6 330 11.4-74h-71v-48c0-20.2 9.9-40 41.7-40h32.3v-63s-29.3-5-57.3-5c-58.5 0-96.7 35.4-96.7 99.6v56.4h-65v74h65v182h80v-182z" fill="#fff"/></svg>
                  <svg viewBox="0 0 512 512" className="h-8 w-8" xmlns="http://www.w3.org/2000/svg"><rect fill="#1da1f2" height="512" rx="15%" width="512"/><path d="m437 152a72 72 0 0 1 -40 12 72 72 0 0 0 32-40 72 72 0 0 1 -45 17 72 72 0 0 0 -122 65 200 200 0 0 1 -145-74 72 72 0 0 0 22 94 72 72 0 0 1 -32-7 72 72 0 0 0 56 69 72 72 0 0 1 -32 1 72 72 0 0 0 67 50 200 200 0 0 1 -105 29 200 200 0 0 0 309-179 200 200 0 0 0 35-37" fill="#fff"/></svg>
                  <svg viewBox="0 0 512 512" className="h-8 w-8" xmlns="http://www.w3.org/2000/svg"><rect fill="#bd081b" height="512" rx="15%" width="512"/><path d="m265 65c-104 0-157 75-157 138 0 37 14 71 45 83 5 2 10 0 12-5l3-18c2-6 1-7-2-12-9-11-15-24-15-43 0-56 41-106 108-106 60 0 92 37 92 85 0 64-28 116-70 116-23 0-40-18-34-42 6-27 19-57 19-77 0-18-9-34-30-34-24 0-42 25-42 58 0 20 7 34 7 34l-29 120a249 249 0 0 0 2 86l3-1c2-3 31-37 40-72l16-61c7 15 29 28 53 28 71 0 119-64 119-151 0-66-56-126-140-126z" fill="#fff"/></svg>
                  <svg fill="#ed1d24" className="h-8 w-8" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><rect height="512" rx="15%" width="512"/><path d="m427 169c-4-15-17-27-32-31-34-9-239-10-278 0-15 4-28 16-32 31-9 38-10 135 0 174 4 15 17 27 32 31 36 10 241 10 278 0 15-4 28-16 32-31 9-36 9-137 0-174" fill="#fff"/><path d="m220 203v106l93-53"/></svg>
                </div>
                {/* <div className="mt-5 flex items-center gap-4">
                  <svg viewBox="0 0 512 512" className="h-8 w-8" xmlns="http://www.w3.org/2000/svg"><rect fill="#20df40" height="512" rx="15%" width="512"/><path d="m395 338c-10-9-22-17-33-23-23-16-43-17-59 6-10 14-23 16-37 10-39-18-68-43-84-82-8-16-8-31 10-42 9-6 19-14 18-28-1-18-44-78-62-84-8-2-14-2-22 0-41 14-57 46-42 85a451 451 0 0 0 251 248l17 5c26 0 57-25 67-50 9-24-10-34-24-45z" fill="#fff"/><path d="m268 138s41-1 72 30c31 30 27 74 27 74m-87-63s18-2 33 14c15 15 13 34 13 34m-71-129s64-3 111 44c47 48 43 114 43 114" fill="none" stroke="#fff" strokeLinecap="round" strokeWidth="17"/></svg>
                  <span className="text-xl text-orange-500">{setting ? setting.siteHotline : ''}</span>
                </div> */}
              </div>
            </div>
          </div>
      </div>
    );
}

$( document ).ready(function(){ 

    let containerFooterApp = document.getElementById('FooterApp');
    if(containerFooterApp){      
      let componentFooterApp = <FooterApp/>;
      
      render(componentFooterApp, containerFooterApp);
      
    }
})