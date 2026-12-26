import React, { useState, useEffect } from 'react';
import { render } from 'react-dom';
import Icon from '@/reactjs/widgets/Icon';
function Auth({user}){

	const [showMenu, setShowMenu] = useState(false)

	const logout = () => {
		axios.post('/logout')
		.then((response) => {
			window.location.href = '/'
		})
	}

	return (
		<div className="relative ">
			<div className="flex items-center gap-1 cursor-pointer" onClick={() => setShowMenu(true)}>
				<Icon name="user" className="w-4 h-4 min-w-4"/>
				<span>{user.name}</span>
			</div>
			{showMenu &&
				<div className="absolute right-0 z-20 top-8">
					<div className="relative py-2 w-36 z-20 bg-white rounded shadow">
						<a href={routePath('account')} className="flex items-center gap-2 cursor-pointer hover:bg-slate-50 py-2 px-3">
							<Icon name="user" className="w-4 h-4"/>
							<span>Tài khoản</span>
						</a>		
						<a href={routePath('orders.index')} className="flex items-center gap-2 cursor-pointer hover:bg-slate-50 py-2 px-3">
							<Icon name="cart-bag" className="w-4 h-4"/>
							<span>Đơn hàng</span>
						</a>		
						<a href={routePath('change-password')} className="flex items-center gap-2 cursor-pointer hover:bg-slate-50 py-2 px-3">
							<Icon name="refresh" className="w-4 h-4"/>
							<span>Đổi mật khẩu</span>
						</a>	
						<div onClick={()=>logout()} className="flex items-center gap-2 cursor-pointer hover:text-amber-500 hover:bg-slate-50 py-2 px-3">
							<Icon name="logout" className="w-4 h-4"/>
							<span>Đăng xuất</span>
						</div>	
					</div>	
					<div onClick={() => setShowMenu(false)} className="fixed inset-0 bg-black opacity-0 z-10"></div>
				</div>	
			}
		</div>
	)
}

$( document ).ready(function(){	
	const AuthUserContainer = document.querySelector('#AuthUser');
	if (AuthUserContainer){
		let props = JSON.parse(AuthUserContainer.dataset.props);
		render(<Auth {...props}/>, AuthUserContainer);
	}
});