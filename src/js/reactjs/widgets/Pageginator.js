import React, { Component } from 'react';

class Pageginator extends Component {
	constructor(props) {
	  	super(props);
	
	  	this.state = {
	  		code: [],
	  		last: [],
	  		first: [],
	  		page: 1,
	  		step: 3
	  	};
	}

	componentDidUpdate(prevProps){
		if(this.props.current_page != prevProps.current_page || this.props.total != prevProps.total ){
			this.generatePage()
		}
	}

	componentDidMount(){
		if(this.props.updateOnMount)
			this.generatePage()
	}

	generatePage(){
		var page = parseInt(this.props.total);
		var current_page = this.props.current_page;

		if(page < this.state.step * 2 + 6){
			this.Add(1, this.props.total + 1);
			
		}
		else if(current_page < this.state.step * 2 + 1){
			this.Add(1, this.state.step * 2 + 4);
			this.Last();
		}
		else if(current_page > page - this.state.step * 2){				
			this.Add(page - this.state.step * 2 - 2, page + 1);
			this.First();
		}
		else{				
			this.Add(current_page - this.state.step, current_page + this.state.step + 1);
			this.First();
			this.Last();
		}
	}

    // add pages by number (from [s] to [f])
    Add(s, f) {    	
    	var page_array = []
		for (var i = s; i < f; i++) {
			page_array.push(i);
		}
		
    	let a_html = page_array.map((i) => {
			return <li key={i} className={this.props.current_page == i ? "active" : ""}
				  	onClick={()=>this.props.onClickPage(i)}>
					<span>{i}</span>
				</li>
		})
       	this.setState({first: []})
       	this.setState({last: []})
        this.setState({code: a_html})
    }

    // add last page with separator
    Last() {
    	var page = parseInt(this.props.total);
        var last = [];
        last.push(<li key={100000}><span>...</span></li>);
        last.push(<li key={page} className={this.props.current_page == page ? "active" : ""}
				  	onClick={()=>this.props.onClickPage(page)}>
					<span>{page}</span>
				</li>);
        this.setState({last: last})
    }

    // add first page with separator
    First() {
        var first = [<li key={1} className={this.props.current_page == 1 ? "active" : ""}
				  	onClick={()=>this.props.onClickPage(1)}>
					<span>{1}</span>
				</li>];
        first.push(<li key={100002}><span>...</span></li>);
        this.setState({first: first});
    }


    // previous page
    Prev() {
        var page = this.props.current_page - 1;
        if (page < 1) {
            page = 1;
        }
        this.props.onClickPage(page);
    }

    // next page
    Next() {
        var page = this.props.current_page + 1;
        if (page > this.props.total) {
            page = this.props.total;
        }
        this.props.onClickPage(page);
    }


	render() {
		let {total} = this.props;
		if(this.state.code.length > 0 && total > 1){
			return (			
				<ul className="pagination">
				  	<li onClick={()=>this.Prev()}>
				  		<span>‹</span>
				  	</li>
					{this.state.first}
					{this.state.code}
					{this.state.last}
				  	<li onClick={()=>this.Next()}>
				  		<span>›</span>
				  	</li>
				</ul>			
			);
		}
		else{
			return <React.Fragment></React.Fragment>
		}
	}
}

export default Pageginator;