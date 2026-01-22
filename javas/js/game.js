       
        var amount = 0;
        var tdArray;
        var currentTD;
        var interval;
        var score = 0;
        
        var counter = 0;

//generate grid
        function generate(){
            
            var nr = document.getElementById("number").value;
            var gameWall = document.getElementById("board");
            
            amount = nr * nr;
            
            var str = "<table>"
            
            for(i=0; i < nr; i++){
                
                str = str + "<tr>";
                
                for(j=0; j < nr; j++){
                    str = str + "<td onclick='checkColor(this)'></td>";
                }
                
                str = str + "</tr>";
            }
            
            
            str = str + "</table>";
            
            str = str + "<br><button onclick='startGame()'>Start Game</button>";
            
            str = str + "<br><button onclick='endGame()'>End Game</button>";

            
        
            gameWall.innerHTML = str;
        };
        
        function viewScoreUp (){
            scoreDiv = document.getElementById("scoreBoard");
            scoreDiv.innerHTML = "<h2>Yey!!</h2>" + "Current Score" + "<br>" + "<br>" + score;
        };
        
            function viewScoreDn (){
            scoreDiv = document.getElementById("scoreBoard");
            scoreDiv.innerHTML = "<h2>Oops!!</h2>" + "<br>" + "Current Score"  +"<br>" + score;
        };
        
        function checkColor(obj){
            
            if(obj.style.backgroundColor == "blue"){
                score++;
                viewScoreUp();
				currentTD.style.backgroundColor = "white";
            }else{
                score--;
                viewScoreDn();
            }
        };
        
        function startGame(){
           tdArray = document.getElementsByTagName("td");
           
           
           var ind = Math.floor(Math.random()* amount);
           
           currentTD = tdArray[ind];
           
           currentTD.style.backgroundColor = "blue";
           
           
           interval = setInterval(changeColor, 2000);
           
        };
        
        function changeColor(){
            
            counter = counter + 1;
            
            if (counter > 50){
                clearInterval(interval);    
            }
            
            currentTD.style.backgroundColor = "white";
            
            
            var ind = Math.floor(Math.random()* amount);
           
           currentTD = tdArray[ind];
           
           currentTD.style.backgroundColor = "blue";
        };


		function endGame(){
			clearInterval(interval); 
				alert("Your score was " + score );
		}