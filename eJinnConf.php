<?php
//Compile before runtime:
// http://localhost/evo/ejinn?config=C:/UniserverZ/www/phploom/exception/eJinnConf.php&export=1
return [
    'author' => 'ArtisticPhoenix',
    'description' => 'eJinn The Exception Genie',
    'package' => 'phloom',
    'subpackage' => 'exception',
    'support' => 'https://github.com/ArtisticPhoenix/eJinn/issues',
    'version' => '3.0.0',
    'license' => 'For license information please view the LICENSE file included with this source code.',
    'reserved' => [0 => 899],
    'namespaces' => [
        'Phloom\Exception' => [
            'subpackage' => 'phloom/exception',
            'buildpath' => __DIR__ . '/src/Exception',
            'interfaces' => [
                [
                    'name'          => 'PhloomExceptionInterface',
                    'description'   => 'Base Exception interface, all exceptions should inherent this interface.'
                ]
            ],
            'implements' => [
                '\Phloom\Exception\PhloomExceptionInterface'
            ],
            'exceptions' => [
                '0' => 'UnknownException',
                //300 block Network Errors
                //400 block Http Client Errors
                //'400'=> 'Http400BadRequest',
                //'401'=> 'Http401Unauthorized',
                //'402'=> 'Http402PaymentRequired',
                //'403'=> 'Http403Forbidden',
                //'404'=>  'Http404NotFound',
                //'405'=> 'Http405MethodNotAllowed',
                //'406'=> 'Http406NotAcceptable',
                //'407'=> 'Http407ProxyAuthenticationRequired',
                //--'408'=> 'Http408RequestTimeout',
                //'409'=> 'Http409Conflict',
                //'410'=> 'Http410Gone',
                //'411'=> 'Http411LengthRequired',
                //'412'=> 'Http412PreconditionFailed',
                //--'413'=> 'Http413PayloadTooLarge',
                //'414'=> 'Http414URITooLong',
                //--'415'=> 'Http415UnsupportedMediaType',
                //'416'=> 'Http416RangeNotSatisfiable',
                //'417'=> 'Http417ExpectationFailed',
                //'418'=> 'Http418Teapot',
                //'421'=> 'Http421MisdirectedRequest',
                //'422'=> 'Http422UnprocessableEntity',
                //--'423'=> 'Http423Locked',
                //'424'=> 'Http424FailedDependency',
                //'425'=> 'Http425TooEarly',
                //'426'=> 'Http426UpgradeRequired',
                //'428'=> 'Http428PreconditionRequired',
                //'429'=> 'Http429TooManyRequests',
                //'431'=> 'Http431RequestHeaderFieldsTooLarge',
                //'451'=> 'Http451UnavailableForLegalReasons',
                //500 block Http Server Errors
                //'500'=> 'Http500InternalServerError',
                //--'501'=> 'Http501NotImplemented',
                //'502'=> 'Http502BadGateway',
                //'503'=> 'Http503ServiceUnavailable',
                //'504'=> 'Http504GatewayTimeout',
                //'505'=> 'Http505HTTPVersionNotSupported',
                //'506'=> 'Http506VariantAlsoNegotiates',
                //'507'=> 'Http507InsufficientStorage',
                //'508'=> 'Http508LoopDetected',
                //'510'=> 'Http510NotExtended',
                //'511'=> 'Http511NetworkAuthenticationRequired',
                //900 block extend PHP default Error class, some of these may never be used in user land, but are included for consistency
                '900' => [
                    'name'          => 'Error',
                    'description'   => 'Base class for all PHP errors.',
                    'extends'       => '\Error'
                ],
                '901'       => [
                    'name'          => 'ArithmeticError',
                    'description'   => 'Error is thrown when an error occurs while performing mathematical operations.
                          These errors include attempting to perform a bitshift by a negative amount, and any call to intdiv() that would result in a value outside the possible bounds of an int. ',
                    'extends'       => '\ArithmeticError'
                ],
                '911'       => [
                    'name'          => 'DivisionByZeroError',
                    'description'   => 'Error is thrown when an attempt is made to divide a number by zero.',
                    'extends'       => '\DivisionByZeroError'
                ],
                '902'       => [
                    'name'          => 'AssertionError',
                    'description'   => 'Error is thrown when an assertion made via assert() fails.',
                    'extends'       => '\AssertionError'
                ],
                '903'       => [
                    'name'          => 'CompileError',
                    'description'   => 'Error is thrown for some compilation errors, which formerly issued a fatal error. ',
                    'extends'       => '\CompileError'
                ],
                '913'       => [
                    'name'          => 'ParseError',
                    'description'   => 'Error is thrown when an error occurs while parsing.',
                    'extends'       => '\ParseError'
                ],
                '904'       => [
                    'name'          => 'TypeError',
                    'description'   => 'Error is thrown when the value being set for a class property does not match
                          the property\'s corresponding declared type Or the argument type being passed to a function does
                          not match its corresponding declared parameter type Or a value being returned from a function 
                          does not match the declared function return type.',
                    'extends'       => '\TypeError'
                ],
                '914'       => [
                    'name'          => 'ArgumentCountError',
                    'description'   => 'Error is thrown when too few arguments are passed to a user-defined function or method.',
                    'extends'       => '\ArgumentCountError',
                ],
                '905'       => [
                    'name'          => 'ValueError',
                    'description'   => 'Error is thrown when the type argument is correct, but the value of it
                          is incorrect. For example, passing a negative integer when the function expects a positive one, 
                          or passing an empty string/array when the function expects it to not be empty.',
                    'extends'       => '\ValueError'
                ],
                '906'       => [
                    'name'          => 'UnhandledMatchError',
                    'description'   => '',
                    'extends'       => '\UnhandledMatchError'
                ],
                //1000 block extend PHP default Exception class, some of these may never be used in user land, but are included for consistency
                '1000' => [
                    'name'          => 'Exception',
                    'description'   => 'Exception thrown if a callback refers to an undefined function or if some
                          arguments are missing.',
                    'extends'       => '\Exception'
                ],
                '1001'       => [
                    'name'          => 'LogicException',
                    'description'   => 'Exception that represents error in the program logic. This kind of exception
                          should lead directly to a fix in your code',
                    'extends'       => '\LogicException'
                ],
                '1011' => [
                    'name'          => 'BadFunctionCallException',
                    'description'   => 'Exception thrown if a callback refers to an undefined function or if some
                          arguments are missing.',
                    'extends'       => '\BadFunctionCallException'
                ],
                '1111'       => [
                    'name'          => 'BadMethodCallException',
                    'description'   => 'Exception thrown if a callback refers to an undefined method or if some
                          arguments are missing.',
                    'extends'       => '\BadMethodCallException',
                ],
                '1021'       => [
                    'name'          => 'DomainException',
                    'description'   => 'Exception thrown if a value does not adhere to a defined valid data domain.
                          This represents errors that should be detected at compile time.',
                    'extends'       => '\DomainException'
                ],
                '1031'       => [
                    'name'          => 'InvalidArgumentException',
                    'description'   => 'Exception thrown if an function or method argument is not of the expected type.',
                    'extends'       => '\InvalidArgumentException'
                ],
                '1041'       => [
                    'name'          => 'LengthException',
                    'description'   => 'Exception thrown if a length is invalid.',
                    'extends'       => '\LengthException'
                ],
                '1051'       => [
                    'name'          => 'OutOfRangeException',
                    'description'   => 'Exception thrown when an illegal index was requested. This represents errors that should be detected at run time. This is the runtime version of DomainException',
                    'extends'       => '\OutOfRangeException'
                ],
                '1002'       => [
                    'name'          => 'RuntimeException',
                    'description'   => 'Exception thrown if an error which can only be found on runtime occurs.',
                    'extends'       => '\RuntimeException'
                ],
                '1012'       => [
                    'name'          => 'OutOfBoundsException',
                    'description'   => 'Exception thrown if a value is not a valid key. This represents errors
                          that should be detected at run time.',
                    'extends'       => '\OutOfBoundsException'
                ],

                '1022'       => [
                    'name'          => 'OverflowException',
                    'description'   => 'Exception thrown when adding an element to a full container.',
                    'extends'       => '\OverflowException'
                ],
                '1032'       => [
                    'name'          => 'RangeException',
                    'description'   => 'Exception thrown to indicate range errors during program execution. Normally
                          this means there was an arithmetic error other than under/overflow. This represents errors that
                          should be detected at run time. This is the runtime version of DomainException.',
                    'extends'       => '\RangeException'
                ],
                '1042'       => [
                    'name'          => 'UnderflowException',
                    'description'   => 'Exception thrown when performing an invalid operation on an empty container,
                          such as removing an element.',
                    'extends'       => '\UnderflowException'
                ],
                '1052'       => [
                    'name'          => 'UnexpectedValueException',
                    'description'   => 'Exception thrown if a value does not match with a set of values.
                          Typically, this happens when a function calls another function and expects the return value to
                          be of a certain type or value, not including arithmetic or buffer related errors.',
                    'extends'       => '\UnexpectedValueException'
                ],
				
				 //5000 block extend Phloom\Parser
				'5000' => ['name' => 'RegistrationShadowing',      'description' => 'Suspicious token registration ordering detected.',   'extends' => '\RuntimeException'],
				'5001' => ['name' => 'FragmentConstraintViolation','description' => 'Grammar fragment contains a forbidden construct.',   'extends' => '\RuntimeException'],
				'5102' => ['name' => 'TokenException',			'description' => 'A banned token or general token error.',   			   'extends' => '\RuntimeException'],
				

				'5100' => ['name' => 'UnexpectedTokenType',        'description' => 'Expected token type did not match.',                 'extends' => 'TokenException'],
				'5101' => ['name' => 'QueueExhausted',             'description' => 'Queue is empty and cannot be refilled.',             'extends' => '\UnderflowException'],

				'5200' => ['name' => 'LexerRegexFailure',          'description' => 'Regex execution failed during lexing.',              'extends' => '\RuntimeException'],
				'5201' => ['name' => 'LexerZeroAdvance',           'description' => 'Lexer encountered a zero-width progress condition.', 'extends' => '\RuntimeException'],

				'5300' => ['name' => 'ProgressViolation',          'description' => 'Parser/queue made no forward progress.',             'extends' => '\RuntimeException'],
				'5301' => ['name' => 'NoParent',                   'description' => 'Parent requested where none exists.',                'extends' => '\LogicException'],
				'5302' => ['name' => 'EmptyChildren',              'description' => 'Children requested but none are present.',           'extends' => '\UnderflowException'],
				'5303' => ['name' => 'DoubleDispatch',             'description' => 'Branch queue dispatch called more than once.',       'extends' => '\LogicException'],

				'5400' => ['name' => 'AssemblerImbalance',         'description' => 'Assembler stack depth is imbalanced.',               'extends' => '\RuntimeException'],

				'5500' => ['name' => 'SourceUnreadable',           'description' => 'Source file/stream cannot be opened/read.',          'extends' => '\RuntimeException'],
				'5501' => ['name' => 'SourceEncodingInvalid',      'description' => 'Source contains invalid/unsupported encoding.',      'extends' => '\UnexpectedValueException'],
				'5502' => ['name' => 'BreakCharacterInvalid',      'description' => 'Break character must be single-byte UTF-8.',        'extends' => '\InvalidArgumentException'],
            ]
        ]
    ]
];
